import { Response } from 'express';

export interface ApiResponse<T = any> {
    success: boolean;
    data?: T;
    message?: string;
    errors?: any;
}

export const successResponse = (res: Response, data: any, message?: string, statusCode = 200) => {
    return res.status(statusCode).json({
        success: true,
        data,
        message,
    });
};

export const errorResponse = (res: Response, message: string, statusCode = 400, errors?: any) => {
    return res.status(statusCode).json({
        success: false,
        message,
        errors,
    });
};

/**
 * Strips sensitive information from user object
 */
export const transformUser = (user: any) => {
    const { password, ...safeUser } = user;
    return safeUser;
};
