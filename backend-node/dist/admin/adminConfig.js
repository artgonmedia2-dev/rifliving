import { AdminJS } from 'adminjs';
import AdminJSExpress from '@adminjs/express';
import { Database, Resource } from '@adminjs/prisma';
import prisma from '../utils/prisma.js';
AdminJS.registerAdapter({ Database, Resource });
export const setupAdmin = async (app) => {
    const adminOptions = {
        resources: [
            {
                resource: { model: prisma.user, client: prisma },
                options: {
                    properties: {
                        password: { isVisible: { list: false, edit: true, filter: false, show: false } },
                    },
                },
            },
            { resource: { model: prisma.listing, client: prisma }, options: {} },
            { resource: { model: prisma.booking, client: prisma }, options: {} },
        ],
        rootPath: '/admin',
    };
    const admin = new AdminJS(adminOptions);
    const adminRouter = AdminJSExpress.buildRouter(admin);
    app.use(admin.options.rootPath, adminRouter);
    console.log(`AdminJS started at http://localhost:8000${admin.options.rootPath}`);
};
