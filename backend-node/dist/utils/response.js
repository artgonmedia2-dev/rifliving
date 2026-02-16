export const successResponse = (res, data, message, statusCode = 200) => {
    return res.status(statusCode).json({
        success: true,
        data,
        message,
    });
};
export const errorResponse = (res, message, statusCode = 400, errors) => {
    return res.status(statusCode).json({
        success: false,
        message,
        errors,
    });
};
/**
 * Strips sensitive information from user object
 */
export const transformUser = (user) => {
    const { password, ...safeUser } = user;
    return safeUser;
};
