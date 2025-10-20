import { ChevronRight } from "lucide-react"
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from "@/Components/ui/collapsible"
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from "@/Components/ui/sidebar"
import {Link, usePage} from "@inertiajs/react";
import {DynamicIcon} from "lucide-react/dynamic";

export function NavMain() {
    const menus = usePage().props.menu
    const page  = usePage().props.page

    return (
        <SidebarGroup>
            <SidebarGroupLabel>Main Navigation</SidebarGroupLabel>
            <SidebarMenu>
                {menus.map((menu, index) => (
                    menu.sub.length === 0 ? (
                        <SidebarMenuItem key={index}>
                            <SidebarMenuButton tooltip={menu.name} className={`${menu.code === page?.active_main ? 'bg-sidebar-accent' : ''}`} asChild>
                                <Link href={menu.link}>
                                    <DynamicIcon name={menu.icon} />
                                    <span>{menu.name}</span>
                                </Link>
                            </SidebarMenuButton>
                        </SidebarMenuItem>
                    ) : <Collapsible
                        key={index}
                        asChild
                        defaultOpen={menu.code === page?.active_main}
                        className="group/collapsible">
                        <SidebarMenuItem>
                            <CollapsibleTrigger asChild>
                                <SidebarMenuButton tooltip={menu.name} className={`${menu.code === page?.active_main ? 'bg-sidebar-accent' : ''}`}>
                                    <DynamicIcon name={menu.icon} />
                                    <span>{menu.name}</span>
                                    <ChevronRight className="ml-auto transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90" />
                                </SidebarMenuButton>
                            </CollapsibleTrigger>
                            <CollapsibleContent>
                                <SidebarMenuSub>
                                    {menu.sub?.map((subItem, i) => (
                                        <SidebarMenuSubItem key={i}>
                                            <Link href={subItem.link}>
                                                <SidebarMenuSubButton className={`${subItem.code === page?.active_sub ? 'bg-sidebar-accent' : ''}`}>
                                                    <span>{subItem.name}</span>
                                                </SidebarMenuSubButton>
                                            </Link>
                                        </SidebarMenuSubItem>
                                    ))}
                                </SidebarMenuSub>
                            </CollapsibleContent>
                        </SidebarMenuItem>
                    </Collapsible>

                ))}
            </SidebarMenu>
        </SidebarGroup>
    )
}
