import {ScrollArea} from "@/Components/ui/scroll-area.jsx";
import {Separator} from "@/Components/ui/separator.jsx";
import {NavTabs} from "@/Components/layout/nav-tabs.jsx";
import {Button} from "@/Components/ui/button.jsx";
import {Link} from "@inertiajs/react";
import {ArrowLeft} from "lucide-react";

export default function ChatbotLayout({ id, children }) {
    const pathname = "";

    const navItems = [
        { name: 'Instructions', href: route('chatbot.detail.show', id) },
        { name: 'Knowledge', href: route('chatbot.detail.knowledge', id) },
        { name: 'External API', href: route('chatbot.detail.externalApi', id) },
        { name: 'Conversations', href: route('chatbot.detail.conversations', id) },
        { name: 'Testing', href: route('chatbot.detail.testing', id) },
        { name: 'Settings', href: route('chatbot.detail.settings', id) },
    ];

    return (
        <ScrollArea className="h-full">
            <div className="flex-1 p-6 md:p-10 pb-16">
                <div className="flex items-center gap-4">
                    <Link href={route('chatbot.index')}>
                        <Button variant="ghost">
                            <ArrowLeft className="mr-2 h-8 w-8" />
                        </Button>
                    </Link>

                    <div className="space-y-0.5">
                        <h2 className="text-2xl font-bold tracking-tight">Pengaturan Chatbot</h2>
                        <p className="text-muted-foreground">
                            Kelola persona, pengetahuan, API, dan riwayat percakapan chatbot Anda di sini.
                        </p>
                    </div>
                </div>

                <Separator className="my-6" />

                <div className="relative flex items-center gap-1">
                    <NavTabs items={navItems} />
                </div>

                <div className="mt-6">{children}</div>
            </div>
        </ScrollArea>
    );
}
