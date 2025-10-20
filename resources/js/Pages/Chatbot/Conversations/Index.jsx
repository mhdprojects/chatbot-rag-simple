import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Head, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import ChatbotLayout from "@/Components/layout/Chatbot/chatbot-layout.jsx";
import {Card, CardContent, CardHeader, CardTitle} from "@/Components/ui/card.jsx";
import {ScrollArea} from "@/Components/ui/scroll-area.jsx";
import {initialUsername} from "@/lib/utils.js";
import * as React from "react";
import {useIsMobile} from "@/hooks/use-mobile.jsx";
import {useEffect, useRef, useState} from "react";
import { SENDER_TYPE_USER} from "@/lib/constant.js";
import MarkdownViewer from "@/Components/layout/markdown-viewer.jsx";

export default function ConversationsIndex({chatbot, conversations}){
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
        }
    ]

    const scrollToIndex = useRef(null);

    const isMobile = useIsMobile()
    const [messageList, setMessageList] = useState([])
    const [isLoading, setIsLoading] = useState(false)
    const [selectedModel, setSelectedModel] = useState(null)

    useEffect(() => {
        scrollToIndex.current?.scrollIntoView({ behavior: "smooth" })
    }, [messageList])

    const clickConversation = async(id, index) => {
        setSelectedModel(conversations.data[index])
        setMessageList([]);
        setIsLoading(true)

        const post = await axios({
            method: "GET",
            url: route('chatbot.detail.conversations.message', [chatbot.data.id, id]),
            headers: { "Content-Type": "application/json" },
        });
        const response = await post.data;
        console.log('response', response)

        setIsLoading(false)
        if (response.length > 0){
            setMessageList(response)
        }
    }

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto">
                <ChatbotLayout id={chatbot.data.id}>
                    <Card className="w-full h-[80vh] flex flex-col">
                        <CardHeader className="flex flex-row items-center justify-between border-b p-4">
                            <div className="flex items-center space-x-3">
                                <div>
                                    <CardTitle className="text-lg">Conversation List</CardTitle>
                                    <p className="text-sm text-gray-500">{conversations.data.length} Chat</p>
                                </div>
                            </div>
                            {
                                selectedModel && (
                                    <div className="flex items-center gap-2">
                                        <div className="flex-col justify-end">
                                            <p className="font-semibold justify-end">{selectedModel.member.name}</p>
                                            <p style={{color: selectedModel.member.channel.color}} className="font-bold text-sm">{selectedModel.member.channel.label}</p>
                                        </div>
                                        <div className="bg-sidebar-primary text-sidebar-primary-foreground font-black flex aspect-square size-8 items-center justify-center rounded-lg">
                                            {initialUsername(selectedModel?.member.name)}
                                        </div>
                                    </div>
                                )
                            }
                        </CardHeader>

                        <CardContent className="flex-1 p-0 overflow-hidden">
                            <div className="h-full flex">
                                <div className={`${isMobile ? 'w-full' : 'w-[30%]'}`}>
                                    <ScrollArea className="h-full">
                                        <div className="flex flex-col space-y-4">
                                            {
                                                conversations.data.map((item, index) => (
                                                    <div key={item.id} onClick={() => clickConversation(item.id, index)} className="flex items-center gap-2 border-b pb-2 pt-1 cursor-pointer hover:bg-gray-50 px-1">
                                                        <div className="bg-sidebar-primary text-sidebar-primary-foreground font-black flex aspect-square size-8 items-center justify-center rounded-lg">
                                                            {initialUsername(item.member.name)}
                                                        </div>
                                                        <div className="flex-1 flex items-center gap-2">
                                                            <div className="flex-1">
                                                                <p className="text-sm font-semibold">{item.member.name}</p>
                                                                <p className="text-xs font-normal">{item.messages_count} chat</p>
                                                            </div>
                                                            <div>
                                                                <p style={{color: item.member.channel.color}} className="font-bold text-sm">{item.member.channel.label}</p>
                                                                <p className="text-xs italic text-gray-500">{item.updated_at}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                ))
                                            }
                                        </div>
                                    </ScrollArea>
                                </div>
                                <div className="h-full border-l"></div>
                                <div className={`${isMobile ? '' : 'w-[70%]'} px-4`}>
                                    <ScrollArea className="h-full">
                                        <div className="flex flex-col space-y-4">
                                            {messageList.map((msg, index) => (
                                                <div
                                                    key={index}
                                                    className={`flex items-start gap-3 ${msg.sender === SENDER_TYPE_USER ? "justify-end pr-4" : ""}`}>
                                                    <div
                                                        className={`max-w-[70%] p-3 rounded-lg ${
                                                            msg.sender === SENDER_TYPE_USER
                                                                ? "bg-blue-500 text-white rounded-br-none"
                                                                : "bg-gray-200 text-gray-800 rounded-bl-none"
                                                        }`}>
                                                        <div className="text-sm">
                                                            <MarkdownViewer content={msg.text} />
                                                        </div>
                                                        <span className={`text-xs mt-1 ${msg.sender === SENDER_TYPE_USER ? "text-gray-200" : "text-gray-500"}`}>{msg.time}</span>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                        <div ref={scrollToIndex} className="h-8"></div>
                                    </ScrollArea>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </ChatbotLayout>
            </div>
        </AdminLayout>
    )
}
