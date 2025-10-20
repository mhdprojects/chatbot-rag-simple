import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Head, Link, router, useForm, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import ChatbotLayout from "@/Components/layout/Chatbot/chatbot-layout.jsx";
import {Card, CardContent, CardHeader, CardTitle} from "@/Components/ui/card.jsx";
import {useEffect, useRef, useState} from "react";
import {Avatar, AvatarFallback, AvatarImage} from "@/Components/ui/avatar.jsx";
import {ScrollArea} from "@/Components/ui/scroll-area.jsx";
import {Input} from "@/Components/ui/input.jsx";
import {Button} from "@/Components/ui/button.jsx";
import {SENDER_TYPE_BOT, SENDER_TYPE_USER} from "@/lib/constant.js";
import {initialUsername} from "@/lib/utils.js";
import {toast} from "sonner";
import {TypingLoading} from "@/Components/layout/typing-loading.jsx";
import MarkdownViewer from "@/Components/layout/markdown-viewer.jsx";

export default function TestingIndex({chatbot, member, conversation}){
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
            title: 'Testing Bot',
        }
    ]

    const { data, setData, post, processing, errors, reset } = useForm({
        conversation_id: conversation.id,
        sender: SENDER_TYPE_USER,
        text: '',
    })

    const [messages, setMessages] = useState(conversation?.messages ?? []);
    const scrollAreaRef = useRef(null);
    const scrollToIndex = useRef(null);
    const [isLoading, setIsLoading] = useState(false)

    useEffect(() => {
        scrollToIndex.current?.scrollIntoView({ behavior: "smooth" })
    }, [messages])

    const handleSendMessage = async() => {
        if (data.text.trim() === "") return;

        const newData = data
        newData.created_at = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        setMessages([...messages, newData]);
        setData('text', '')

        console.log('before', messages)

        setIsLoading(true);
        const post = await axios({
            method: "POST",
            url: route('chatbot.detail.testing.create', chatbot.data.id),
            headers: { "Content-Type": "application/json" },
            data: data
        });
        const response = await post.data;

        setIsLoading(false);
        if (response.status){
            setMessages([...messages, response.data]);
            console.log('after', messages)
        }else {
            toast.error(response.message)
        }
    };

    const handleKeyPress = async(e) => {
        if (e.key === 'Enter') {
            await handleSendMessage();
        }
    };

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto">
                <ChatbotLayout id={chatbot.data.id}>
                    <Card className="w-full h-[80vh] flex flex-col">
                        <CardHeader className="flex flex-row items-center justify-between border-b p-4">
                            <div className="flex items-center space-x-3">
                                <Avatar>
                                    <AvatarImage src="https://github.com/shadcn.png" />
                                    <AvatarFallback>{initialUsername(member.name)}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <CardTitle className="text-lg">{member.name}</CardTitle>
                                    <p className="text-sm text-gray-500">{chatbot.data.name}</p>
                                </div>
                            </div>
                        </CardHeader>

                        <CardContent className="flex-1 p-4 overflow-hidden">
                            <ScrollArea className="h-full pr-4" ref={scrollAreaRef}>
                                <div className="flex flex-col space-y-4">
                                    {messages.map((msg, index) => (
                                        <div
                                            key={index}
                                            className={`flex items-start gap-3 ${msg.sender === SENDER_TYPE_USER ? "justify-end" : ""}`}>
                                            {msg.sender === SENDER_TYPE_BOT && (
                                                <Avatar className="w-8 h-8">
                                                    <AvatarImage src="https://github.com/shadcn.png" />
                                                    <AvatarFallback>CB</AvatarFallback>
                                                </Avatar>
                                            )}
                                            <div
                                                className={`max-w-[70%] p-3 rounded-lg ${
                                                    msg.sender === SENDER_TYPE_USER
                                                        ? "bg-blue-500 text-white rounded-br-none"
                                                        : "bg-gray-200 text-gray-800 rounded-bl-none"
                                                }`}>
                                                <div className="text-sm">
                                                    <MarkdownViewer content={msg.text} />
                                                </div>
                                                <span className={`text-xs mt-1 ${msg.sender === SENDER_TYPE_USER ? "text-gray-200" : "text-gray-500"}`}>{msg.created_at}</span>
                                            </div>
                                            {msg.sender === SENDER_TYPE_USER && (
                                                <Avatar className="w-8 h-8">
                                                    <AvatarImage src="https://github.com/vercel.png" />
                                                    <AvatarFallback>{initialUsername(member.name)}</AvatarFallback>
                                                </Avatar>
                                            )}
                                        </div>
                                    ))}
                                </div>

                                {
                                    isLoading && (
                                        <div className="mt-2 flex flex-col space-y-4">
                                            <div className={`flex items-start gap-3`}>
                                                <div className="h-8 w-8"></div>
                                                <div className={`max-w-[70%] p-3 rounded-lg bg-gray-200 text-gray-800 rounded-bl-none`}>
                                                    <TypingLoading />
                                                </div>
                                            </div>
                                        </div>
                                    )
                                }
                                <div ref={scrollToIndex}></div>
                            </ScrollArea>
                        </CardContent>

                        <div className="p-4 border-t flex items-center space-x-2">
                            <Input
                                placeholder="Type a message..."
                                value={data.text}
                                onChange={(e) => setData('text', e.target.value)}
                                onKeyPress={handleKeyPress}
                                className="flex-1"/>
                            <Button onClick={handleSendMessage}>Send</Button>
                        </div>
                    </Card>
                </ChatbotLayout>
            </div>
        </AdminLayout>
    )
}
