import * as React from "react"
import { NavMain } from "@/Components/layout/nav-main"
import { NavUser } from "@/Components/layout/nav-user"
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarRail,
} from "@/Components/ui/sidebar"
import {NavTeamSwitcher} from "@/Components/layout/nav-team-switcher.jsx";

export function AppSidebar({...props}) {
    return (
        <Sidebar collapsible="icon" {...props}>
            <SidebarHeader>
                <NavTeamSwitcher />
            </SidebarHeader>
            <SidebarContent>
                <NavMain />
            </SidebarContent>
            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
            <SidebarRail />
        </Sidebar>
    )
}
