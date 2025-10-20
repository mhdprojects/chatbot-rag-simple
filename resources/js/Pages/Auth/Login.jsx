import {Head, Link, useForm} from "@inertiajs/react";
import {Card, CardContent, CardDescription, CardHeader, CardTitle} from "@/Components/ui/card";
import {Input} from "@/Components/ui/input";
import {Label} from "@/Components/ui/label"
import {Checkbox} from "@/Components/ui/checkbox";
import SubmitButton from "@/Components/layout/submit-button";
import imgLogo from "../../../img/logo.png"
import TextError from "@/Components/layout/text-error.jsx";

export default function Login({label}){

    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <>
            <Head title="Login" />

            <div className="flex min-h-svh flex-col items-center justify-center gap-6 bg-gray-50 p-6 md:p-10">
                <div className="flex w-full max-w-sm flex-col gap-6">
                    <div className="flex flex-col gap-2 justify-center items-center font-extrabold text-xl text-center text-gray-600 uppercase">
                        <img src={imgLogo} alt="Logo" className="h-16"/>

                        {label}
                    </div>

                    <div className="flex flex-col gap-6">
                        <Card>
                            <CardHeader className="text-center">
                                <CardTitle className="text-xl">Welcome back</CardTitle>
                                <CardDescription>
                                    Login with your account
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <form onSubmit={submit}>
                                    <div className="grid gap-6">
                                        <div className="grid gap-2">
                                            <Label htmlFor="email">Email</Label>
                                            <Input
                                                id="email"
                                                type="email"
                                                placeholder="m@example.com"
                                                value={data.email}
                                                onChange={(e) => setData('email', e.target.value)}
                                                required
                                                autoFocus
                                            />
                                            <TextError message={errors.email} className="mt-2"/>
                                        </div>
                                        <div className="grid gap-2">
                                            <label htmlFor="password">Password</label>
                                            <Input id="password"
                                                   value={data.password}
                                                   onChange={(e) => setData('password', e.target.value)}
                                                   type="password" required />
                                        </div>
                                        <div className="grid gap-2">
                                            <div className="flex items-center gap-2">
                                                <Checkbox id="remember" name="remember"
                                                          checked={data.remember}
                                                          onCheckedChange={(e) => {
                                                              setData(
                                                                  'remember',
                                                                  (e || false),
                                                          )
                                                          }}/>
                                                <Label htmlFor="remember">Remember Me</Label>
                                            </div>
                                        </div>

                                        <SubmitButton label="Login" isLoading={processing} className="mt-4 flex-1" />
                                    </div>
                                </form>
                            </CardContent>
                        </Card>
                    </div>

                    <div className="text-center text-sm">
                        Don&apos;t have an account?{" "}
                        <Link href={route('register')} className="underline underline-offset-4">
                            Sign up
                        </Link>
                    </div>
                </div>
            </div>
        </>
    )
}
