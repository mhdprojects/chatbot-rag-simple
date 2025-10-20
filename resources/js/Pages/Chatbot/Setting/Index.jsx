import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Head, useForm, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import ChatbotLayout from "@/Components/layout/Chatbot/chatbot-layout.jsx";
import TelegramSetting from "@/Components/layout/Chatbot/setting/telegram-setting.jsx";

export default function SettingIndex({chatbot, telegram}){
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

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto">
                <ChatbotLayout id={chatbot.data.id}>
                    <div className="space-y-4">
                        {telegram !== null && <TelegramSetting chatbot={chatbot} telegram={telegram}/> }
                    </div>
                </ChatbotLayout>
            </div>
        </AdminLayout>
    )
}
