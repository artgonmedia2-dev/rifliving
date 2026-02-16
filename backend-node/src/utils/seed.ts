import bcrypt from 'bcryptjs';
import prisma from './prisma.js';

async function main() {
    const hashedPassword = await bcrypt.hash('password', 12);

    const admin = await prisma.user.upsert({
        where: { email: 'admin@rifliving.com' },
        update: {},
        create: {
            email: 'admin@rifliving.com',
            name: 'Admin User',
            password: hashedPassword,
            role: 'admin',
            is_verified: true,
        },
    });

    console.log('Seeded admin user:', admin.email);
}

main()
    .catch((e) => {
        console.error(e);
        process.exit(1);
    })
    .finally(async () => {
        await prisma.$disconnect();
    });
