import { Response } from 'express';
import prisma from '../utils/prisma.js';
import { AuthenticatedRequest } from '../types/auth.js';
import { successResponse, errorResponse } from '../utils/response.js';
import { bookingSchema } from '../schemas/validation.js';

export const store = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const user = req.user;
        if (!user) return errorResponse(res, 'Unauthenticated', 401);

        // Only clients can create bookings
        if (user.role !== 'client') {
            return errorResponse(res, 'Only clients can create bookings', 403);
        }

        const validatedData = bookingSchema.parse(req.body);
        const { listingId, requested_date, message } = validatedData;

        // Check if listing exists
        const listing = await prisma.listing.findUnique({
            where: { id: listingId },
        });

        if (!listing) {
            return errorResponse(res, 'Listing not found', 404);
        }

        // Cannot book own listing
        if (listing.ownerId === user.id) {
            return errorResponse(res, 'You cannot book your own listing', 403);
        }

        // Availability check
        if (listing.status !== 'disponible') {
            return errorResponse(res, 'This listing is no longer available', 400);
        }

        const booking = await prisma.booking.create({
            data: {
                listingId,
                clientId: user.id,
                requested_date: new Date(requested_date),
                message: message || null,
                status: 'pending',
            },
            include: {
                listing: true,
                client: { select: { name: true, phone: true } },
            },
        });

        return successResponse(res, booking, 'Booking requested successfully', 201);
    } catch (error: any) {
        if (error.name === 'ZodError') {
            return errorResponse(res, 'Validation failed', 422, error.errors);
        }
        console.error('Error creating booking:', error);
        return errorResponse(res, 'Booking failed', 500);
    }
};

export const myBookings = async (req: AuthenticatedRequest, res: Response) => {
    try {
        const user = req.user;
        if (!user) return errorResponse(res, 'Unauthenticated', 401);

        const bookings = await prisma.booking.findMany({
            where: {
                OR: [
                    { clientId: user.id },
                    { listing: { ownerId: user.id } },
                ],
            },
            include: {
                listing: true,
                client: { select: { name: true, phone: true, email: true } },
            },
            orderBy: { createdAt: 'desc' },
        });

        return successResponse(res, bookings);
    } catch (error: any) {
        console.error('Error fetching bookings:', error);
        return errorResponse(res, 'Failed to fetch bookings', 500);
    }
};
