import prisma from '../utils/prisma.js';
import { Response } from 'express';
import { AuthenticatedRequest } from '../types/auth.js';
import { successResponse, errorResponse } from '../utils/response.js';
import { listingSchema } from '../schemas/validation.js';

export const index = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const { city, category, type, district, max_price } = req.query;

        const where: any = { status: 'disponible' };

        if (city) where.city = city as string;
        if (category) where.category = category as string;
        if (type) where.type = type as string;
        if (district) where.district = { contains: district as string };
        if (max_price) where.price = { lte: parseFloat(max_price as string) };

        const listings = await prisma.listing.findMany({
            where,
            include: { owner: { select: { name: true, phone: true, role: true, is_verified: true } } },
            orderBy: { createdAt: 'desc' },
            take: 20,
        });
        return successResponse(res, listings);
    } catch (error: any) {
        console.error('Error fetching listings:', error);
        return errorResponse(res, 'Failed to fetch listings', 500);
    }
};

export const show = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const idParam = req.params.id as string;
        const id = parseInt(idParam);
        if (isNaN(id)) {
            return errorResponse(res, 'Invalid listing ID', 400);
        }

        const listing = await prisma.listing.findUnique({
            where: { id },
            include: { owner: { select: { name: true, phone: true, role: true, is_verified: true } } },
        });

        if (!listing) {
            return errorResponse(res, 'Listing not found', 404);
        }

        return successResponse(res, listing);
    } catch (error: any) {
        console.error('Error fetching listing:', error);
        return errorResponse(res, 'Failed to fetch listing', 500);
    }
};

export const store = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const user = req.user;
        if (!user) return errorResponse(res, 'Unauthenticated', 401);

        // Role check
        if (!['semsar', 'proprietaire', 'admin'].includes(user.role)) {
            return errorResponse(res, 'Forbidden: Insufficient permissions', 403);
        }

        // Semsar verification check
        if (user.role === 'semsar') {
            const userData = await prisma.user.findUnique({ where: { id: user.id } });
            if (!userData?.is_verified) {
                return errorResponse(res, 'Semsar account must be verified to post listings', 403);
            }
        }

        const validatedData = listingSchema.parse(req.body);

        const listing = await prisma.listing.create({
            data: {
                title: validatedData.title,
                description: validatedData.description,
                type: validatedData.type,
                category: validatedData.category,
                price: validatedData.price as any,
                surface: validatedData.surface,
                rooms: validatedData.rooms,
                bathrooms: validatedData.bathrooms,
                city: validatedData.city,
                district: validatedData.district,
                address: validatedData.address,
                latitude: validatedData.latitude as any,
                longitude: validatedData.longitude as any,
                photos: validatedData.photos,
                status: validatedData.status,
                is_featured: validatedData.is_featured,
                owner: { connect: { id: user.id } }
            },
        });

        return successResponse(res, listing, 'Listing created successfully', 201);
    } catch (error: any) {
        if (error.name === 'ZodError') {
            return errorResponse(res, 'Validation failed', 422, error.errors);
        }
        console.error('Error creating listing:', error);
        return errorResponse(res, 'Failed to create listing', 500);
    }
};

export const update = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const user = req.user;
        if (!user) return errorResponse(res, 'Unauthenticated', 401);

        const idParam = req.params.id as string;
        const id = parseInt(idParam);
        if (isNaN(id)) {
            return errorResponse(res, 'Invalid listing ID', 400);
        }

        const listing = await prisma.listing.findUnique({ where: { id } });
        if (!listing) {
            return errorResponse(res, 'Listing not found', 404);
        }

        // Ownership check
        if (listing.ownerId !== user.id && user.role !== 'admin') {
            return errorResponse(res, 'Forbidden: Ownership required', 403);
        }

        // Partial validation for update
        const partialSchema = listingSchema.partial();
        const validatedData = partialSchema.parse(req.body);

        const updatedListing = await prisma.listing.update({
            where: { id },
            data: {
                ...validatedData,
                price: validatedData.price !== undefined ? (validatedData.price as any) : undefined,
            },
        });

        return successResponse(res, updatedListing, 'Listing updated successfully');
    } catch (error: any) {
        if (error.name === 'ZodError') {
            return errorResponse(res, 'Validation failed', 422, error.errors);
        }
        console.error('Error updating listing:', error);
        return errorResponse(res, 'Update failed', 500);
    }
};

export const destroy = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const user = req.user;
        if (!user) return errorResponse(res, 'Unauthenticated', 401);

        const idParam = req.params.id as string;
        const id = parseInt(idParam);
        if (isNaN(id)) {
            return errorResponse(res, 'Invalid listing ID', 400);
        }

        const listing = await prisma.listing.findUnique({ where: { id } });
        if (!listing) {
            return errorResponse(res, 'Listing not found', 404);
        }

        // Ownership check
        if (listing.ownerId !== user.id && user.role !== 'admin') {
            return errorResponse(res, 'Forbidden: Ownership required', 403);
        }

        await prisma.listing.delete({ where: { id } });
        return successResponse(res, null, 'Listing deleted successfully');
    } catch (error: any) {
        console.error('Error deleting listing:', error);
        return errorResponse(res, 'Deletion failed', 500);
    }
};
