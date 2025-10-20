import {Head, Link, useForm, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Button, buttonVariants} from "@/Components/ui/button.jsx";
import {ArrowLeft, Trash, } from "lucide-react";
import {Separator} from "@/Components/ui/separator.jsx";
import {Card, CardContent} from "@/Components/ui/card.jsx";
import {Label} from "@/Components/ui/label.jsx";
import {Input} from "@/Components/ui/input.jsx";
import TextError from "@/Components/layout/text-error.jsx";
import {Select, SelectContent, SelectItem, SelectTrigger, SelectValue} from "@/Components/ui/select.jsx";
import {Textarea} from "@/Components/ui/textarea.jsx";
import SubmitButton from "@/Components/layout/submit-button.jsx";
import {useRef, useState} from "react";
import {KNOWLEDGE_TYPE_DOC, KNOWLEDGE_TYPE_TEXT} from "@/lib/constant.js";
import {Switch} from "@/Components/ui/switch.jsx";

export default function KnowledgeForm({chatbot, types, methods, form}){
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
            title: chatbot.data.name,
            link: route('chatbot.detail.knowledge', chatbot.data.id)
        },
        {
            title: 'Create',
        }
    ]

    const [media, setMedia] = useState(form?.media ?? null)
    const fileUpload = useRef(null);

    const { data, setData, post, put, processing, errors, reset } = useForm({
        chatbot_id: chatbot.data.id,
        title: form?.title ?? '',
        type: form?.type ?? '',
        chunk_method: form?.chunk_method ?? '',
        media_id: form?.media_id ?? '',
        content: form?.content ?? '',
        is_rechunk: false,
    })

    const handleFileChange = async(e) => {
        const selectedFile = e.target.files?.[0];
        if (selectedFile) {
            const formData = new FormData();
            formData.append('file', selectedFile)

            try {
                const post = await axios({
                    method: "post",
                    url: route('media.upload'),
                    data: formData,
                    headers: { "Content-Type": "multipart/form-data" },
                });
                const response = await post.data;
                console.log(response)

                if (response.success){
                    setMedia(response.data)
                    setData('media_id', response.data.id)

                    fileUpload.current.value = "";
                }
            } catch(error) {
                console.log(error)
            }
        }
    };

    const removeFile = async () => {
        if (media === null){
            return;
        }

        try {
            const post = await axios({
                method: "DELETE",
                url: route('media.delete', media.id),
                headers: { "Content-Type": "application/json" },
            });
            const response = await post.data;
            console.log(response)

            if (response.success){
                setMedia(null)
                setData('media_id', '')
            }
        } catch(error) {
            console.log(error)
        }
    }

    const onSubmit = (e) => {
        e.preventDefault();

        if (form === null){
            post(route('chatbot.detail.knowledge.store', chatbot.data.id));
        }else{
            put(route('chatbot.detail.knowledge.update', [chatbot.data.id, form?.id]));
        }
    }

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto flex-1 p-6 md:p-10 pb-16">
                <div className="flex items-center gap-4">
                    <Link href={route('chatbot.detail.knowledge', chatbot.data.id)}>
                        <Button variant="ghost">
                            <ArrowLeft className="mr-2 h-8 w-8" />
                        </Button>
                    </Link>

                    <div className="space-y-0.5">
                        <h2 className="text-2xl font-bold tracking-tight">Create Knowledge</h2>
                    </div>
                </div>
                <Separator className="my-6" />

                <Card className="mx-4">
                    <CardContent>
                        <form onSubmit={onSubmit}>
                            <div className="mt-8 grid gap-4 p-1">
                                <div className="flex flex-col space-y-1.5">
                                    <Label>Knowledge Title</Label>
                                    <Input value={data.title}
                                           onChange={(e) => setData('title', e.target.value)}
                                           placeholder="Knowledge Title" />
                                    <TextError className="mt-1" message={errors.title} />
                                </div>

                                <div className="flex flex-col space-y-1.5">
                                    <Label>Chunk Type</Label>
                                    <Select value={data.chunk_method} onValueChange={(value) => setData('chunk_method', value)}>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Select Chunk Type" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {Object.entries(methods).map(([value, label]) => (
                                                <SelectItem key={value} value={value}>{label}</SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <TextError className="mt-1" message={errors.chunk_method} />
                                </div>

                                <div className="flex flex-col space-y-1.5">
                                    <Label>Type Knowledge</Label>
                                    <Select value={data.type} onValueChange={(value) => setData('type', value)}>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Select Type" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {Object.entries(types).map(([value, label]) => (
                                                <SelectItem key={value} value={value}>{label}</SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <TextError className="mt-1" message={errors.type} />
                                </div>

                                {
                                    data.type === KNOWLEDGE_TYPE_DOC && (
                                        media === null ? (
                                            <div className="flex flex-col space-y-1.5">
                                                <Label>Document File</Label>
                                                <Input
                                                    id="file"
                                                    type="file"
                                                    ref={fileUpload}
                                                    onChange={handleFileChange}
                                                    accept=".pdf,.docx,"
                                                    className="rounded-md file:mr-4 file:py-0.5 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary/90"/>
                                                <TextError className="mt-1" message={errors.type} />
                                            </div>
                                        ) : (
                                            <div className="flex flex-col space-y-1.5">
                                                <Label>Document File</Label>

                                                <div className="rounded-lg border">
                                                    <div className="flex items-center justify-between p-2">
                                                        <span className="text-sm font-semibold">{media.original_filename}</span>
                                                        <Button type="button" onClick={() => removeFile()}
                                                                variant="destructive" size="icon"><Trash/></Button>
                                                    </div>
                                                    <div className="px-2 pb-2 text-xs text-gray-500">
                                                        <p>{media.file_size} bytes</p>
                                                        <p>{media.mime_type}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        )
                                    )
                                }

                                {
                                    data.type === KNOWLEDGE_TYPE_TEXT && (
                                        <div className="grid w-full gap-1.5">
                                            <Label>Content</Label>
                                            <Textarea
                                                value={data.content}
                                                onChange={(e) => setData('content', e.target.value)}
                                                placeholder="Masukan content knowledge disini"
                                                rows={8}/>
                                            <TextError className="mt-1" message={errors.content} />
                                        </div>
                                    )
                                }

                                {
                                    form !== null && (
                                        <div className="flex items-center justify-between rounded-lg border p-3">
                                            <label htmlFor="is_active" className="text-sm font-medium">
                                                Chunk Document Ulang
                                            </label>

                                            <Switch id="is_active"
                                                    onCheckedChange={(checked) => setData('is_rechunk', checked)}
                                                    checked={data.is_rechunk}/>
                                        </div>
                                    )
                                }
                            </div>

                            <div className="mt-12 flex items-center gap-2 justify-end">
                                <Link href={route('chatbot.detail.knowledge', chatbot.data.id)} className={buttonVariants({variant: "secondary"})}>Cancel</Link>
                                <SubmitButton label="Save" isLoading={processing} />
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </AdminLayout>

    )
}
