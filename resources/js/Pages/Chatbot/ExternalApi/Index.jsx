import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Head, Link, router, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import ChatbotLayout from "@/Components/layout/Chatbot/chatbot-layout.jsx";
import {Card, CardContent, CardHeader, CardTitle} from "@/Components/ui/card.jsx";
import {useMemo, useState} from "react";
import SearchBox from "@/Components/layout/search-box.jsx";
import {Button, buttonVariants} from "@/Components/ui/button.jsx";
import {Pencil, Plus, Trash, X} from "lucide-react";
import {Table, TableBody, TableCell, TableHead, TableHeader, TableRow} from "@/Components/ui/table.jsx";
import {Badge} from "@/Components/ui/badge.jsx";
import PagePagination from "@/Components/layout/page-pagination.jsx";
import {cn} from "@/lib/utils.js";
import {ConfirmDialog} from "@/lib/confirm-dialog.js";

export default function ExternalApiIndex({chatbot, data}) {
    const page = usePage().props.page
    const breadcrumbList = [
        {
            title: "Home",
            link: route('dashboard')
        },
        {
            title: "Chatbot",
            link: route('chatbot.index')
        },
        {
            title: chatbot.data.name
        }
    ]

    const [keyword, setKeyword] = useState('')

    const refresh = () => {
        const param = {
            page: data.current_page,
            keyword: keyword,
        }

        router.get(route('chatbot.detail.externalApi', chatbot.data.id), param, {
            replace: true,
            preserveState: true,
        })
    }

    const a = useMemo(() => {
        refresh()
        return true;
    }, [keyword]);

    const handleDelete = (id) => {
        ConfirmDialog("Apakah ada yakin hapus data ini?", () => {
            router.delete(route('chatbot.detail.externalApi.update', [chatbot.data.id, id]))
        },);
    }

    const handleClearFilters = () =>{
        setKeyword('')
    }

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto">
                <ChatbotLayout id={chatbot.data.id}>
                    <Card>
                        <CardHeader>
                            <div className="flex items-center justify-between">
                                <CardTitle>External API</CardTitle>

                                <Link href={route('chatbot.detail.externalApi.create', chatbot.data.id)} className={buttonVariants({variant: 'default'})}>
                                    <Plus/> Create New
                                </Link>
                            </div>
                        </CardHeader>
                        <CardContent className="space-y-4">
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
                                            <TableHead>Api Name</TableHead>
                                            <TableHead>Base Url</TableHead>
                                            <TableHead>Auth Type</TableHead>
                                            <TableHead>Status</TableHead>
                                            <TableHead className="w-[30] text-right">#</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        {
                                            data.data.length === 0 ? (
                                                <TableRow>
                                                    <TableCell className="text-center text-gray-600 text-sm" colSpan={5}>No External Api created yet.</TableCell>
                                                </TableRow>
                                            ) : (
                                                data.data.map((item) => (
                                                    <TableRow key={item.id} >
                                                        <TableCell className="font-semibold">
                                                            {item.api_name}
                                                        </TableCell>
                                                        <TableCell>
                                                            {item.base_url}
                                                        </TableCell>
                                                        <TableCell>
                                                            {
                                                                item.auth_type && (
                                                                    <Badge variant="outline">
                                                                        {item.auth_type?.label}
                                                                    </Badge>
                                                                )
                                                            }
                                                        </TableCell>
                                                        <TableCell>
                                                            {item.is_active ? <Badge>Active</Badge> : <Badge variant="destructive">Inactive</Badge>}
                                                        </TableCell>
                                                        <TableCell className="text-right">
                                                            <Link href={route('chatbot.detail.externalApi.edit', [chatbot.data.id, item.id])}
                                                                  className={cn(buttonVariants({variant: "ghost", size: "icon"}), 'text-blue-700 bg-blue-50 hover:bg-blue-200 hover:text-blue-700')}>
                                                                <Pencil/>
                                                            </Link>
                                                            <Button variant="ghost" size="icon" type="button" onClick={() => handleDelete(item.id)}
                                                                className="ml-1 text-red-700 bg-red-50 hover:bg-red-200 hover:text-red-700">
                                                                <Trash/>
                                                            </Button>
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
                        </CardContent>
                    </Card>
                </ChatbotLayout>
            </div>
        </AdminLayout>
    )
}
