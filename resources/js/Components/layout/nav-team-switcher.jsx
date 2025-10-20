"use client"

import * as React from "react"
import { ChevronsUpDown } from "lucide-react"
import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from "@/Components/ui/sidebar"
import {Link, usePage} from "@inertiajs/react";
import imgLogo from "../../../img/logo.png";
import {initialUsername} from "@/lib/utils.js";

export function NavTeamSwitcher() {
    const team = usePage().props.auth.team;

    return (
        <SidebarMenu>
            <SidebarMenuItem>
                <Link href={route('dashboard')} className="cursor-pointer">
                    <SidebarMenuButton
                        size="lg"
                        className="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground">
                        <div className="bg-sidebar-primary text-sidebar-primary-foreground font-black flex aspect-square size-8 items-center justify-center rounded-lg">
                            {initialUsername(team?.name)}
                        </div>
                        <div className="grid flex-1 text-left text-sm leading-tight">
                            <span className="truncate font-black uppercase">
                              {team?.name}
                            </span>
                            <span className="truncate text-xs">Backoffice</span>
                        </div>
                        <ChevronsUpDown className="ml-auto" />
                    </SidebarMenuButton>
                </Link>
            </SidebarMenuItem>
        </SidebarMenu>
    )
}
