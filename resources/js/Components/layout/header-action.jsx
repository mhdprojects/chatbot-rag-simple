import {SidebarTrigger} from "@/Components/ui/sidebar";
import {Separator} from "@/Components/ui/separator";
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList, BreadcrumbPage,
    BreadcrumbSeparator
} from "@/Components/ui/breadcrumb";
import {Link} from "@inertiajs/react";

export default function HeaderAction({items}){

    return (
        <header className="flex h-16 shrink-0 items-center gap-2 transition-[width,height] ease-linear group-has-[[data-collapsible=icon]]/sidebar-wrapper:h-12">
            <div className="flex items-center gap-2 px-4">
                <SidebarTrigger className="-ml-1" />
                <Separator orientation="vertical" className="mr-2 h-4" />
                <Breadcrumb>
                    <BreadcrumbList>
                        {
                            items.map((item, index) => {
                                if (index === 0){
                                    return <BreadcrumbItem key={index} className="hidden md:block">
                                        {
                                            item.link ? (
                                                <BreadcrumbLink asChild>
                                                    <Link href={item.link ?? "#"}>{item.title}</Link>
                                                </BreadcrumbLink>
                                            ) : (
                                                <BreadcrumbPage>{item.title}</BreadcrumbPage>
                                            )
                                        }
                                    </BreadcrumbItem>
                                }else{
                                    return <div key={index} className="flex items-center">
                                        <BreadcrumbSeparator className="hidden md:block" />
                                        <BreadcrumbItem>
                                            {
                                                item.link ? (
                                                    <BreadcrumbLink asChild>
                                                        <Link href={item.link ?? "#"}>{item.title}</Link>
                                                    </BreadcrumbLink>
                                                ) : (
                                                    <BreadcrumbPage>{item.title}</BreadcrumbPage>
                                                )
                                            }
                                        </BreadcrumbItem>
                                    </div>
                                }
                            })
                        }
                    </BreadcrumbList>
                </Breadcrumb>
            </div>
        </header>
    )
}
