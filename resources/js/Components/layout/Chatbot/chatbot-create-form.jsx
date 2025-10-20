import {useState} from "react";
import {Button} from "@/Components/ui/button.jsx";
import SubmitButton from "@/Components/layout/submit-button.jsx";
import {useForm} from "@inertiajs/react";
import {Label} from "@/Components/ui/label.jsx";
import {Input} from "@/Components/ui/input.jsx";
import TextError from "@/Components/layout/text-error.jsx";
import {
    Dialog, DialogClose,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger
} from "@/Components/ui/dialog.jsx";
import CurrencyText from "@/Components/layout/currency-text.jsx";
import {Circle, CircleCheck} from "lucide-react";

export default function ChatbotCreateForm({plans, children}){
    const [open, setOpen] = useState(false);

    const { data, setData, post, put, processing, errors, reset } = useForm({
        name: '',
        subscription_plan_id: '',
    })

    const onSubmit = (e) => {
        e.preventDefault()

        post(route('chatbot.store'), {
            onSuccess: () => {
                reset('name', 'subscription_plan_id');
                setOpen(false);
            }
        })
    }

    return (
        <Dialog open={open} onOpenChange={setOpen}>

                <DialogTrigger asChild>{children}</DialogTrigger>
                <DialogContent className="w-full max-w-[80vw]">
                    <DialogHeader>
                        <DialogTitle>Create New Chatbot</DialogTitle>
                    </DialogHeader>
                    <form onSubmit={onSubmit}>
                        <div className="mt-8 grid gap-4">
                            <div className="flex flex-col space-y-1.5">
                                <Label>Brand Name</Label>
                                <Input value={data.name}
                                       onChange={(e) => setData('name', e.target.value)}
                                       placeholder="Brand Name" />
                                <TextError className="mt-1" message={errors.name} />
                            </div>

                            <div>
                                <h2 className="font-semibold">Choose Your Plan</h2>
                                <p className="text-muted-foreground text-sm">Select the plan that best fits your chatbot needs</p>
                                <div className="mt-2 grid grid-cols-3 gap-4">
                                    {plans.map((plan) => (
                                        <button onClick={() => setData('subscription_plan_id', plan.id)} key={plan.id} type="button" className={`flex w-full  ${data.subscription_plan_id === plan.id ? 'border-primary bg-primary/10' : 'border-gray-200'} border rounded-lg p-4 hover:shadow-lg transition-colors`}>
                                            <div className="grid w-full items-start justify-items-start">
                                                <div className="w-full flex items-center gap-1">
                                                    <h4 className="flex-1 font-semibold text-lg flex justify-items-start">{plan.name}</h4>

                                                    <div>
                                                        {data.subscription_plan_id === plan.id ? <CircleCheck /> : <Circle />}
                                                    </div>
                                                </div>

                                                <h2 className="mt-1">{plan.price === 0 ? <span className="font-semibold text-xl">Free</span> : <CurrencyText value={plan.price} className="font-semibold text-xl"/>} /month</h2>

                                            </div>
                                        </button>
                                    ))}
                                </div>
                                <TextError className="mt-1" message={errors.subscription_plan_id} />
                            </div>
                        </div>

                        <div className="mt-12 flex items-center gap-2 justify-end">
                            <DialogClose asChild>
                                <Button variant="outline">Cancel</Button>
                            </DialogClose>

                            <SubmitButton label="Save" isLoading={processing} />
                        </div>
                    </form>
                </DialogContent>
        </Dialog>
    )
}
