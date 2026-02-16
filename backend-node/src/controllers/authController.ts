import { Request, Response } from 'express';
import bcrypt from 'bcryptjs';
import jwt from 'jsonwebtoken';
import prisma from '../utils/prisma.js';
import { config } from '../utils/config.js';
import { UserPayload, AuthenticatedRequest } from '../types/auth.js';
import { successResponse, errorResponse, transformUser } from '../utils/response.js';
import { registerSchema, loginSchema } from '../schemas/validation.js';

export const register = async (req: Request, res: Response) => {
    try {
        const validatedData = registerSchema.parse(req.body);
        const { name, email, password, phone, role } = validatedData;

        const existingUser = await prisma.user.findUnique({ where: { email } });
        if (existingUser) {
            return errorResponse(res, 'User already exists', 400);
        }

        if (phone) {
            const existingPhone = await prisma.user.findUnique({ where: { phone } });
            if (existingPhone) {
                return errorResponse(res, 'Phone number already in use', 400);
            }
        }

        const hashedPassword = await bcrypt.hash(password, 12);
        const user = await prisma.user.create({
            data: {
                name: String(name),
                email: String(email),
                password: hashedPassword,
                phone: phone ? String(phone) : null,
                role: role || 'client',
            },
        });

        const payload: UserPayload = { id: user.id, email: user.email, role: user.role as any };
        const token = jwt.sign(payload, config.JWT_SECRET, { expiresIn: '7d' });

        return successResponse(res, { user: transformUser(user), token }, 'Registration successful', 201);
    } catch (error: any) {
        if (error.name === 'ZodError') {
            return errorResponse(res, 'Validation failed', 422, error.errors);
        }
        console.error('Registration error:', error);
        return errorResponse(res, 'Registration failed', 500);
    }
};

export const login = async (req: Request, res: Response) => {
    try {
        const validatedData = loginSchema.parse(req.body);
        const { email, password } = validatedData;

        const user = await prisma.user.findUnique({ where: { email } });
        if (!user) {
            return errorResponse(res, 'Invalid credentials', 401);
        }

        const isMatch = await bcrypt.compare(password, user.password);
        if (!isMatch) {
            return errorResponse(res, 'Invalid credentials', 401);
        }

        const payload: UserPayload = { id: user.id, email: user.email, role: user.role as any };
        const token = jwt.sign(payload, config.JWT_SECRET, { expiresIn: '7d' });

        return successResponse(res, { user: transformUser(user), token }, 'Login successful');
    } catch (error: any) {
        if (error.name === 'ZodError') {
            return errorResponse(res, 'Validation failed', 422, error.errors);
        }
        console.error('Login error:', error);
        return errorResponse(res, 'Login failed', 500);
    }
};

export const logout = (req: Request, res: Response) => {
    return successResponse(res, null, 'Logged out successfully');
};

export const getCurrentUser = async (req: AuthenticatedRequest, res: Response) => {
    try {
        if (!req.user) {
            return errorResponse(res, 'Not authenticated', 401);
        }

        const user = await prisma.user.findUnique({
            where: { id: req.user.id }
        });

        if (!user) {
            return errorResponse(res, 'User not found', 404);
        }

        return successResponse(res, transformUser(user));
    } catch (error: any) {
        console.error('Error getting user:', error);
        return errorResponse(res, 'Failed to get user', 500);
    }
};
