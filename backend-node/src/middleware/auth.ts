import { Response, NextFunction } from 'express';
import jwt from 'jsonwebtoken';
import { AuthenticatedRequest, UserPayload } from '../types/auth.js';

const JWT_SECRET = process.env.JWT_SECRET;

export const authMiddleware = (req: AuthenticatedRequest, res: Response, next: NextFunction) => {
    // Ensuring secret exists before proceeding
    if (!JWT_SECRET) {
        console.error('CRITICAL: JWT_SECRET is not configured in environment variables');
        return res.status(500).json({
            message: 'Internal Server Error: Secure environment not configured'
        });
    }

    const authHeader = req.headers.authorization;
    const token = authHeader?.split(' ')[1];

    if (!token) {
        return res.status(401).json({
            message: 'Authentication required'
        });
    }

    try {
        const decoded = jwt.verify(token, JWT_SECRET) as UserPayload;
        req.user = decoded;
        next();
    } catch (error) {
        return res.status(401).json({
            message: 'Invalid or expired token'
        });
    }
};
