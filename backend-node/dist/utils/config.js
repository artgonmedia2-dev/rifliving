import dotenv from 'dotenv';
dotenv.config();
export const config = {
    JWT_SECRET: process.env.JWT_SECRET,
    PORT: process.env.PORT || '8000',
};
if (!config.JWT_SECRET) {
    console.error('CRITICAL: JWT_SECRET environment variable is missing.');
    process.exit(1);
}
