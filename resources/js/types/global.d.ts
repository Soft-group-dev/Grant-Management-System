import type { Auth } from './auth';

// Extend ImportMeta interface for Vite...
declare module 'vite/client' {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME: string;
        [key: string]: string | boolean | undefined;
    }

    interface ImportMeta {
        readonly env: ImportMetaEnv;
        readonly glob: <T>(pattern: string) => Record<string, () => Promise<T>>;
    }
}

declare module '@inertiajs/core' {
    export interface PageProps {
        name: string;
        auth: Auth;
        sidebarOpen: boolean;
        applicationStats?: {
            inProgressCount: number;
            noScoreCount: number;
            scoredCount: number;
            missingGrantTypeCount: number;
            rejectedCount: number;
        };
        dashboardStats?: {
            totalApplications: number;
            reviewedApplications: number;
            reviewedToday: number;
            registrar: {
                inProgress: number;
                approved: number;
                rejected: number;
            };
            admin: {
                inProgress: number;
                approved: number;
                rejected: number;
            };
            final: {
                inProgress: number;
                approved: number;
                rejected: number;
            };
            facultyDistribution: Array<{
                faculty_name: string;
                dean_full_name: string;
                applications_count: number;
            }>;
        };
        [key: string]: unknown;
    }
}
