import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
};

export interface Rol {
    idRol: number;
    nombreRol: string;
    estado: boolean;
}

export interface User {
    id: number;
    name: string;
    nombre: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    rol?: Rol;
}

export type BreadcrumbItemType = BreadcrumbItem;

export interface Carrera {
    idCarrera: number;
    nombreCarrera: string;
}

export interface Autor {
    idAutor: number;
    nombre: string;
}

export interface Documento {
    idDocumento: number;
    titulo: string;
    resumen?: string;
    archivo_pdf?: string;
    anio: number;
    fecha_subida: string;
    estado: boolean;
    created_at: string;
    carrera?: Carrera;
    autores?: Autor[];
    usuario?: User;
}

export interface DashboardStats {
    totalDocumentos: number;
    totalUsuarios: number;
    totalCarreras: number;
    totalAutores: number;
    totalModalidades: number;
}
