import { z } from 'zod';

export const registerSchema = z.object({
    name: z.string().min(2, 'Name must be at least 2 characters'),
    email: z.string().email('Invalid email address'),
    password: z.string().min(8, 'Password must be at least 8 characters'),
    phone: z.string().optional().nullable(),
    role: z.enum(['client', 'semsar', 'proprietaire']).default('client'),
});

export const loginSchema = z.object({
    email: z.string().email('Invalid email address'),
    password: z.string().min(1, 'Password is required'),
});

export const listingSchema = z.object({
    title: z.string().min(3, 'Title is too short'),
    description: z.string().default(''),
    type: z.enum(['vente', 'location']),
    category: z.string(),
    price: z.number().positive(),
    surface: z.number().default(0),
    rooms: z.number().int().default(0),
    bathrooms: z.number().int().default(0),
    city: z.string(),
    district: z.string().optional().nullable(),
    address: z.string(),
    latitude: z.number().optional().nullable(),
    longitude: z.number().optional().nullable(),
    photos: z.string().optional().nullable(),
    status: z.enum(['disponible', 'reserve', 'vendu', 'loue']).default('disponible'),
    is_featured: z.boolean().default(false),
});

export const bookingSchema = z.object({
    listingId: z.number().int().positive(),
    requested_date: z.string().refine((val) => !isNaN(Date.parse(val)), {
        message: "Invalid date format",
    }).refine((val) => new Date(val) > new Date(), {
        message: "Requested date must be in the future",
    }),
    message: z.string().optional().nullable(),
});
