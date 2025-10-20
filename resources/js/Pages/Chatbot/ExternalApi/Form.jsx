import {Head, Link, useForm, usePage} from "@inertiajs/react";
import HeaderAction from "@/Components/layout/header-action.jsx";
import AdminLayout from "@/Layouts/admin-layout.jsx";
import {Button, buttonVariants} from "@/Components/ui/button.jsx";
import {ArrowLeft, Plus, Trash, X} from "lucide-react";
import {Separator} from "@/Components/ui/separator.jsx";
import {Card, CardContent} from "@/Components/ui/card.jsx";
import {Label} from "@/Components/ui/label.jsx";
import {Input} from "@/Components/ui/input.jsx";
import TextError from "@/Components/layout/text-error.jsx";
import {Select, SelectContent, SelectItem, SelectTrigger, SelectValue} from "@/Components/ui/select.jsx";
import {Textarea} from "@/Components/ui/textarea.jsx";
import {Switch} from "@/Components/ui/switch.jsx";
import SubmitButton from "@/Components/layout/submit-button.jsx";

export default function ExternalApiForm({chatbot, auth_types, methods, params, form}){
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
            link: route('chatbot.detail.externalApi', chatbot.data.id)
        },
        {
            title: 'Create',
        }
    ]

    const none = 'none';

    const { data, setData, post, put, processing, errors, reset } = useForm({
        chatbot_id: form?.chatbot_id ?? chatbot.data.id,
        api_name: form?.api_name ??'',
        base_url: form?.base_url ??'',
        auth_type: form?.auth_type ?? none,
        credentials: form?.credentials ?? '',
        endpoints_config: form?.endpoints_config ?? [],
        is_active: form?.is_active ?? true,
    })

    console.log(data)

    const addRow = () => {
        setData('endpoints_config', [
            ...data.endpoints_config,
            {
                name: '',
                method: 'GET',
                url: '',
                description: '',
                param_map: [],
            }])
    }

    const removeRow = (index) => {
        const newEndpoints = data.endpoints_config.filter((_, i) => i !== index);
        setData('endpoints_config', newEndpoints);
    }

    const addParameter = (index) => {
        const model = data.endpoints_config
        model[index].param_map.push({
            type: '',
            field: '',
        })

        setData('endpoints_config', model)
    }

    const removeParameter = (index, idx) => {
        const model = data.endpoints_config
        const params = model[index];

        model[index].param_map = params.param_map.filter((_, i) => i !== idx)
        setData('endpoints_config', model);
    }

    const onSubmit = (e) => {
        e.preventDefault();

        if (form === null){
            post(route('chatbot.detail.externalApi.store', chatbot.data.id));
        }else{
            put(route('chatbot.detail.externalApi.update', [chatbot.data.id, form?.id]));
        }
    }

    return (
        <AdminLayout>
            <Head title={page?.title} />

            <HeaderAction items={breadcrumbList}/>

            <div className="container mx-auto flex-1 p-6 md:p-10 pb-16">
                <div className="flex items-center gap-4">
                    <Link href={route('chatbot.detail.externalApi', chatbot.data.id)}>
                        <Button variant="ghost">
                            <ArrowLeft className="mr-2 h-8 w-8" />
                        </Button>
                    </Link>

                    <div className="space-y-0.5">
                        <h2 className="text-2xl font-bold tracking-tight">Create External API</h2>
                    </div>
                </div>
                <Separator className="my-6" />

                <Card className="mx-4">
                    <CardContent>
                        <form onSubmit={onSubmit}>
                            <div className="mt-8 grid gap-4 p-1">
                                <div className="flex flex-col space-y-1.5">
                                    <Label>Api Name</Label>
                                    <Input value={data.api_name}
                                           onChange={(e) => setData('api_name', e.target.value)}
                                           placeholder="Api Name" />
                                    <TextError className="mt-1" message={errors.api_name} />
                                </div>

                                <div className="grid md:grid-cols-2 gap-4">
                                    <div className="flex flex-col space-y-1.5">
                                        <Label>Base Url</Label>
                                        <Input value={data.base_url}
                                               onChange={(e) => setData('base_url', e.target.value)}
                                               placeholder="https://" />
                                        <TextError className="mt-1" message={errors.base_url} />
                                    </div>

                                    {
                                        form === null && (
                                            <div className="flex flex-col space-y-1.5">
                                                <Label>Auth Type</Label>
                                                <Select value={data.auth_type} onValueChange={(value) => setData('auth_type', value)}>
                                                    <SelectTrigger>
                                                        <SelectValue placeholder="Select Auth Type" />
                                                    </SelectTrigger>
                                                    <SelectContent>
                                                        {Object.entries(auth_types).map(([value, label]) => (
                                                            value ? <SelectItem key={value} value={value}>{label}</SelectItem> : <></>
                                                        ))}
                                                    </SelectContent>
                                                </Select>
                                                <TextError className="mt-1" message={errors.auth_type} />
                                            </div>
                                        )
                                    }
                                </div>

                                {
                                    (data.auth_type !== none && form === null) && (
                                        <div className="flex flex-col space-y-1.5">
                                            <Label>Credential</Label>
                                            <Textarea value={data.credentials}
                                                      rows={4}
                                                      onChange={(e) => setData('credentials', e.target.value)}
                                                      placeholder="Credential" />
                                            <TextError className="mt-1" message={errors.credentials} />
                                        </div>
                                    )
                                }

                                <div>
                                    {
                                        data.endpoints_config.map((item, index) => (
                                            <div key={index} className="mb-4 border rounded-lg p-4 flex gap-2 items-start">
                                                <div className="flex-1 space-y-4">
                                                    <div className="grid md:grid-cols-3 gap-4">
                                                        <div className="flex flex-col space-y-1.5">
                                                            <Label>End Point Name</Label>
                                                            <Input value={item.name}
                                                                   onChange={(e) => {
                                                                       const newEndpoints = [...data.endpoints_config];
                                                                       newEndpoints[index].name = e.target.value;
                                                                       setData('endpoints_config', newEndpoints);
                                                                   }}
                                                                   placeholder="Get Customers" />
                                                            <TextError className="mt-1" message={errors.name} />
                                                        </div>
                                                        <div className="flex flex-col space-y-1.5">
                                                            <Label>Method</Label>
                                                            <Select value={item.method} onValueChange={(value) => {
                                                                const newEndpoints = [...data.endpoints_config];
                                                                newEndpoints[index].method = value;
                                                                setData('endpoints_config', newEndpoints);
                                                            }}>
                                                                <SelectTrigger>
                                                                    <SelectValue placeholder="Select Auth Type" />
                                                                </SelectTrigger>
                                                                <SelectContent>
                                                                    {Object.entries(methods).map(([value, label]) => (
                                                                        value ? <SelectItem key={value} value={value}>{label}</SelectItem> : <></>
                                                                    ))}
                                                                </SelectContent>
                                                            </Select>
                                                            <TextError className="mt-1" message={errors['endpoints_config.'+index+'.method']} />
                                                        </div>
                                                        <div className="flex flex-col space-y-1.5">
                                                            <Label>Url</Label>
                                                            <Input value={item.url}
                                                                   onChange={(e) => {
                                                                       const newEndpoints = [...data.endpoints_config];
                                                                       newEndpoints[index].url = e.target.value;
                                                                       setData('endpoints_config', newEndpoints);
                                                                   }}
                                                                   placeholder="/example/{id}" />
                                                            <TextError className="mt-1" message={errors.url} />
                                                        </div>
                                                    </div>

                                                    <div>
                                                        {item.param_map.length > 0 && (<p className="font-semibold text-md mb-4 mt-4">Api Parameter</p>)}
                                                        <div className="space-y-4">
                                                            {item.param_map.map((param, idx) => (
                                                                <div key={idx} className="flex items-end gap-4">
                                                                    <div className="flex flex-col space-y-1.5">
                                                                        <Label>Type Parameter</Label>
                                                                        <Select value={param.type} onValueChange={(value) => {
                                                                            const model = data.endpoints_config
                                                                            model[index].param_map[idx].type = value

                                                                            setData('endpoints_config', model)
                                                                        }}>
                                                                            <SelectTrigger>
                                                                                <SelectValue placeholder="Select Param Type" />
                                                                            </SelectTrigger>
                                                                            <SelectContent>
                                                                                {Object.entries(params).map(([value, label]) => (
                                                                                    value ? <SelectItem key={value} value={value}>{label}</SelectItem> : <></>
                                                                                ))}
                                                                            </SelectContent>
                                                                        </Select>
                                                                    </div>
                                                                    <div className="flex flex-col space-y-1.5">
                                                                        <Label>Nama Parameter</Label>
                                                                        <Input value={param.field}
                                                                               onChange={(e) => {
                                                                                   const model = data.endpoints_config
                                                                                   model[index].param_map[idx].field = e.target.value

                                                                                   setData('endpoints_config', model)
                                                                               }}
                                                                               placeholder="query" />
                                                                    </div>
                                                                    <Button type="button" size="sm" onClick={() => removeParameter(index, idx)}><X/></Button>
                                                                </div>
                                                            ))}
                                                        </div>
                                                    </div>
                                                    <Button onClick={() => addParameter(index)} type="button" variant="secondary" size="sm">Add Parameter</Button>

                                                    <div className="flex flex-col space-y-1.5">
                                                        <Label>Description</Label>
                                                        <Input value={item.description}
                                                               onChange={(e) => {
                                                                   const newEndpoints = [...data.endpoints_config];
                                                                   newEndpoints[index].description = e.target.value;
                                                                   setData('description', newEndpoints);
                                                               }}
                                                               placeholder="Endpoint Description" />
                                                        <TextError className="mt-1" message={errors.description} />
                                                    </div>
                                                </div>
                                                <Button type="button" onClick={() => removeRow(index)} variant="ghost" size="sm" className="border border-red-500 hover:bg-red-100">
                                                    <Trash className="h-4 w-4 text-red-600" />
                                                </Button>
                                            </div>
                                        ))
                                    }

                                    <Button type="button" onClick={addRow} variant="outline" size="sm" className="w-full"><Plus/> Add End point</Button>
                                </div>

                                <div className="flex items-center justify-between rounded-lg border p-3">
                                    <label htmlFor="is_active" className="text-base font-medium">
                                        Active
                                    </label>

                                    <Switch id="is_active"
                                            onCheckedChange={(checked) => setData('is_active', checked)}
                                            checked={data.is_active}/>
                                </div>

                            </div>

                            <div className="mt-12 flex items-center gap-2 justify-end">
                                <Link href={route('chatbot.detail.externalApi', chatbot.data.id)} className={buttonVariants({variant: "secondary"})}>Cancel</Link>
                                <SubmitButton label="Save" isLoading={processing} />
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </AdminLayout>

    )
}
