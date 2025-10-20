import { AppSidebar } from "@/Components/layout/app-sidebar"
import {
    SidebarInset,
    SidebarProvider,
} from "@/Components/ui/sidebar"
import {useEffect} from "react";
import {toast} from "sonner";
import {usePage} from "@inertiajs/react";
import {Toaster} from "@/Components/ui/sonner.jsx";

export default function AdminLayout({children}) {
    const flash = usePage().props.flash

    useEffect(() => {
        if (flash.type !== null){
            if (flash.type === 'success'){
                toast.success(flash.message)
            }else{
                toast.error(flash.message)
            }
        }
    }, [flash]);

    return (
        <SidebarProvider>
            <AppSidebar />
            <SidebarInset>
                {children}
                <Toaster richColors/>
            </SidebarInset>
        </SidebarProvider>
    )
}
