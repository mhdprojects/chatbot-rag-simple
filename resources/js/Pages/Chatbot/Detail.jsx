import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Head, useForm, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import ChatbotLayout from "@/Components/layout/Chatbot/chatbot-layout.jsx";
import {Card, CardContent, CardDescription, CardHeader, CardTitle} from "@/Components/ui/card.jsx";
import {Textarea} from "@/Components/ui/textarea.jsx";
import {Label} from "@/Components/ui/label.jsx";
import {Input} from "@/Components/ui/input.jsx";
import TextError from "@/Components/layout/text-error.jsx";
import SubmitButton from "@/Components/layout/submit-button.jsx";

export default function ChatbotDetail({chatbot}){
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

    const { data, setData, put, processing, errors, reset } = useForm({
        name: chatbot?.data?.name ?? '',
        assistant_name: chatbot?.data?.assistant_name,
        greeting_message: chatbot?.data?.greeting_message,
        roles_and_objectives: chatbot?.data?.roles_and_objectives,
        language_style: chatbot?.data?.language_style,
        response_rules: chatbot?.data?.response_rules,
        example_output: chatbot?.data?.example_output,
    })

    const onSubmit = (e) => {
        e.preventDefault()

        put(route('chatbot.detail.show', chatbot.data.id))
    }

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto">
                <ChatbotLayout id={chatbot.data.id}>
                    <Card>
                        <CardHeader>
                            <CardTitle>Instruksi Persona</CardTitle>
                            <CardDescription>
                                Berikan prompt atau instruksi yang jelas untuk mendefinisikan persona dan perilaku chatbot.
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={onSubmit} className="space-y-4">
                                <div className="grid w-full gap-1.5">
                                    <Label>Brand Name</Label>
                                    <Input value={data.name}
                                           onChange={(e) => setData('name', e.target.value)}
                                           placeholder="Brand Name" />
                                    <TextError className="mt-1" message={errors.name} />
                                </div>

                                <div className="grid w-full gap-1.5">
                                    <Label>Assistant Name</Label>
                                    <Input value={data.assistant_name}
                                           onChange={(e) => setData('assistant_name', e.target.value)}
                                           placeholder="Assistant Name" />
                                    <TextError className="mt-1" message={errors.assistant_name} />
                                </div>

                                <div className="grid w-full gap-1.5">
                                    <Label>Greeting Message</Label>
                                    <Textarea
                                        value={data.greeting_message}
                                        onChange={(e) => setData('greeting_message', e.target.value)}
                                        placeholder="Halo, saya adalah asisten virtual Anda. Bagaimana saya bisa membantu Anda hari ini?"
                                        rows={4}/>
                                    <TextError className="mt-1" message={errors.greeting_message} />
                                </div>

                                <div>
                                    <pre className="bg-gray-100 p-2 rounded mt-2 text-xs">
                                        <p className="font-semibold underline mb-2">Gunakan code ini untuk:</p>
                                        <code>
                                            &#123;bot&#125; menampilkan nama assistant yang telah Anda tentukan, misalnya: <strong>{data.assistant_name}</strong>.<br/>
                                            &#123;brand&#125; menampilkan nama brand yang telah Anda tentukan, misalnya: <strong>{data.name}</strong>.
                                        </code>
                                    </pre>
                                </div>

                                <div className="grid w-full gap-1.5">
                                    <Label>Peran & Tujuan</Label>
                                    <Textarea
                                        value={data.roles_and_objectives}
                                        onChange={(e) => setData('roles_and_objectives', e.target.value)}
                                        placeholder="Saya adalah asisten virtual yang dirancang untuk membantu Anda dengan pertanyaan terkait produk dan layanan kami. Tujuan saya adalah memberikan informasi yang akurat dan membantu Anda menemukan solusi terbaik."
                                        rows={8}/>
                                    <TextError className="mt-1" message={errors.roles_and_objectives} />
                                </div>

                                <div className="grid w-full gap-1.5">
                                    <Label>Gaya Bahasa</Label>
                                    <Textarea
                                        value={data.language_style}
                                        onChange={(e) => setData('language_style', e.target.value)}
                                        placeholder="Gunakan bahasa yang sopan dan profesional. Hindari penggunaan jargon teknis yang mungkin tidak dipahami oleh pengguna umum."
                                        rows={8}/>
                                    <TextError className="mt-1" message={errors.language_style} />
                                </div>

                                <div className="grid w-full gap-1.5">
                                    <Label>Aturan Respons (Prioritas Tinggi)</Label>
                                    <Textarea
                                        value={data.response_rules}
                                        onChange={(e) => setData('response_rules', e.target.value)}
                                        placeholder="Jika pertanyaan tidak terkait dengan produk atau layanan kami, arahkan pengguna ke sumber daya yang relevan atau tawarkan bantuan lebih lanjut."
                                        rows={8}/>
                                    <TextError className="mt-1" message={errors.response_rules} />
                                </div>

                                <div className="grid w-full gap-1.5">
                                    <Label>Contoh Output</Label>
                                    <Textarea
                                        value={data.example_output}
                                        onChange={(e) => setData('example_output', e.target.value)}
                                        placeholder="Contoh output yang diharapkan dari chatbot. Misalnya, 'Terima kasih telah menghubungi kami. Bagaimana saya bisa membantu Anda hari ini?'"
                                        rows={8}/>
                                    <TextError className="mt-1" message={errors.example_output} />
                                </div>

                                <div>
                                    <SubmitButton label="Simpan Perubahan" className="mt-8" isLoading={processing}/>
                                </div>
                            </form>
                        </CardContent>
                    </Card>
                </ChatbotLayout>
            </div>
        </AdminLayout>
    )
}
