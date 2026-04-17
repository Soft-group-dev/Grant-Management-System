import type { Auth } from './auth';

export type AppPageProps = {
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
            reviewers: Array<{
                id: number;
                name: string;
                reviewed_count: number;
            }>;
        };
        admin: {
            inProgress: number;
            approved: number;
            rejected: number;
            reviewers: Array<{
                id: number;
                name: string;
                reviewed_count: number;
            }>;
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
};
