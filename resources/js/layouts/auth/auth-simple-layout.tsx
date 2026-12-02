import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';

interface AuthSimpleLayoutProps {
    children: ReactNode;
    title: string;
    description: string;
}

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: AuthSimpleLayoutProps) {
    return (
        <div className="flex min-h-screen flex-col items-center justify-center bg-[#F5F7F6] px-4 py-8 sm:px-6">

            {/* LOGO AND SYSTEM NAME */}
            <div className="mb-8 text-center">
                <Link
                    href="/"
                    className="inline-flex flex-col items-center gap-3"
                >
                    <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-700 text-white shadow-lg shadow-teal-700/20">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="32"
                            height="32"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            strokeWidth="2"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        >
                            <path d="M3 2v7a3 3 0 0 0 6 0V2" />
                            <path d="M6 2v20" />
                            <path d="M19 2v20" />
                            <path d="M19 2a4 4 0 0 0-4 4v4h4" />
                        </svg>
                    </div>

                    <span className="text-xl font-bold tracking-tight text-slate-800">
                        Restaurant Reservation
                    </span>
                </Link>
            </div>

            {/* AUTHENTICATION CARD */}
            <div className="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/50 sm:p-8">

                <div className="mb-7 text-center">
                    <h1 className="text-2xl font-bold tracking-tight text-slate-800">
                        {title}
                    </h1>

                    <p className="mt-2 text-sm leading-relaxed text-slate-500">
                        {description}
                    </p>
                </div>

                {children}

            </div>

            {/* FOOTER */}
            <p className="mt-8 text-center text-xs text-slate-500">
                © {new Date().getFullYear()} Restaurant Reservation System
            </p>

        </div>
    );
}
