import {Card, CardContent, CardHeader, CardTitle} from "@/Components/ui/card.jsx";
import { useForm} from "@inertiajs/react";
import {Label} from "@/Components/ui/label.jsx";
import {Input} from "@/Components/ui/input.jsx";
import TextError from "@/Components/layout/text-error.jsx";
import SubmitButton from "@/Components/layout/submit-button.jsx";
import {CirclePower} from "lucide-react";

export default function TelegramSetting({chatbot, telegram}){
    const { data, setData, put, processing, errors, reset } = useForm({
        chatbot_id: chatbot.data.id,
        channel: telegram.channel.value ?? '',
        api_key: telegram.api_key ?? '',
        is_active: telegram.is_active ?? false
    })

    const onSubmit = (e) => {
        e.preventDefault()

        put(route('chatbot.detail.settings.telegram', chatbot.data.id))
    }

    return (
        <Card>
            <CardHeader>
                <div className="flex items-center justify-between">
                    <CardTitle>Setting Telegram</CardTitle>
                    <div>
                        <CirclePower className={`${data.is_active ? 'text-green-500' : 'text-red-600'} w-6 h-6`} />
                    </div>
                </div>
            </CardHeader>
            <CardContent className="space-y-4">
                <form onSubmit={onSubmit}>
                    <div className="flex flex-col space-y-1.5">
                        <Label>Api Key</Label>
                        <Input value={data.api_key}
                               onChange={(e) => setData('api_key', e.target.value)}
                               placeholder="Api Key" />
                        <TextError className="mt-1" message={errors.api_key} />
                    </div>

                    <div className="mt-4 flex flex-col space-y-1.5">
                        <Label>Webhook URL</Label>
                        <Input value={route('webhook.telegram', chatbot.data.id)}
                               className="bg-slate-50"
                               placeholder="Webhook URL" readonly/>
                    </div>

                    <div className="mt-8 flex items-center gap-2">
                        <SubmitButton label="Save & Connect" isLoading={processing} />
                    </div>
                </form>
            </CardContent>
        </Card>
    )
}
