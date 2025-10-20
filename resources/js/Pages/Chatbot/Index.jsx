import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Head, Link, router, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import { useMemo, useState} from "react";
import CreateButton from "@/Components/layout/create-button.jsx";
import {Table, TableBody, TableCell, TableHead, TableHeader, TableRow} from "@/Components/ui/table.jsx";
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem, DropdownMenuSeparator,
    DropdownMenuTrigger
} from "@/Components/ui/dropdown-menu.jsx";
import {Button, buttonVariants} from "@/Components/ui/button.jsx";
import {ChevronRight, MoreHorizontal, Pencil, Plus, Trash2, X} from "lucide-react";
import PagePagination from "@/Components/layout/page-pagination.jsx";
import SearchBox from "@/Components/layout/search-box.jsx";
import {ConfirmDialog} from "@/lib/confirm-dialog.js";
import {Select, SelectContent, SelectItem, SelectTrigger, SelectValue} from "@/Components/ui/select.jsx";
import {Badge} from "@/Components/ui/badge.jsx";
import LabelColor from "@/Components/layout/label-color.jsx";
import LabelDefault from "@/Components/layout/label-default.jsx";
import ChatbotCreateForm from "@/Components/layout/Chatbot/chatbot-create-form.jsx";
import {dateFormat} from "@/lib/utils.js";

const breadcrumbList = [
    {
        title: "Home",
        link: route('dashboard')
    },
    {
        title: "Chatbot"
    }
]

export default function ChatbotIndex({data, plans}){
    const page = usePage().props.page
    const [keyword, setKeyword] = useState('')

    const refresh = () => {
        const param = {
            page: data.current_page,
            keyword: keyword,
        }

        router.get(route('chatbot.index'), param, {
            replace: true,
            preserveState: true,
        })
    }

    const a = useMemo(() => {
        refresh()
        return true;
    }, [keyword]);

    const handleDelete = (id) => {
        ConfirmDialog('Apakah anda yakin untuk hapus data ini?', () => {
            router.delete(route('chatbot.delete', id));
        })
    }

    const handleClearFilters = () =>{
        setKeyword('')
    }

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="px-4 py-4">
                <div className="flex items-center justify-end mb-8">
                    <ChatbotCreateForm plans={plans}>
                        <Button variant="default" type="button" className="cursor-pointer"><Plus/> Create New</Button>
                    </ChatbotCreateForm>
                </div>

                <div className="flex flex-col sm:flex-row gap-4 mb-4">
                    <SearchBox data={keyword} setData={(e) => setKeyword(e)} />
                    <div className="flex gap-2">
                        {
                            (keyword) && (
                                <Button variant="outline" onClick={handleClearFilters} size="icon" className="px-2 hover:bg-red-100">
                                    <X className="h-4 w-4 text-red-600" />
                                </Button>
                            )
                        }
                    </div>
                </div>

                <div className="bg-card text-card-foreground flex flex-col gap-6 rounded-lg border py-0.5 shadow-sm">
                    <Table>
                        <TableHeader>
                            <TableRow className="bg-gray-50 font-semibold uppercase">
                                <TableHead>Brand Name</TableHead>
                                <TableHead>Plan</TableHead>
                                <TableHead>Expired Date</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead className="w-[30] text-right">#</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {
                                data.data.length === 0 ? (
                                    <TableRow>
                                        <TableCell className="text-center text-gray-600 text-sm" colSpan={5}>No chatbots created yet.</TableCell>
                                    </TableRow>
                                ) : (
                                    data.data.map((item) => (
                                        <TableRow key={item.id} >
                                            <TableCell className="font-semibold">
                                                <Link href={route('chatbot.detail.show', item.id)} className="hover:underline">{item.name}</Link>
                                            </TableCell>
                                            <TableCell>
                                                {item.subscription_plan?.name}
                                            </TableCell>
                                            <TableCell>
                                                {item.active_until_at ? dateFormat(item.active_until_at) : '-'}
                                            </TableCell>
                                            <TableCell>
                                                {item.is_active ? <Badge>Active</Badge> : <Badge variant="destructive">Inactive</Badge>}
                                            </TableCell>
                                            <TableCell className="text-right">
                                                <Link href={route('chatbot.detail.show', item.id)} className={buttonVariants({variant: "ghost", size: "icon"})}>
                                                    <ChevronRight/>
                                                </Link>
                                            </TableCell>
                                        </TableRow>
                                    ))
                                )
                            }
                        </TableBody>
                    </Table>
                </div>

                {data && (
                    <PagePagination data={data} className="mt-4" />
                )}
            </div>
        </AdminLayout>
    )
}
