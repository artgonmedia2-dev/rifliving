import { Request } from 'express';

export interface UserPayload {
    id: number;
    email: string;
    role: 'admin' | 'semsar' | 'proprietaire' | 'client';
}

export interface AuthenticatedRequest extends Request {
    user?: UserPayload;
}
