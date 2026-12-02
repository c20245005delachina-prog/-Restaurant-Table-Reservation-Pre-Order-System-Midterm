import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { FormEventHandler } from 'react';

import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';

interface LoginForm {
    [key: string]: string | boolean;
    email: string;
    password: string;
    remember: boolean;
}

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
}

export default function Login({ status, canResetPassword }: LoginProps) {
    const { data, setData, post, processing, errors, reset } = useForm<LoginForm>({
        email: '',
        password: '',
        remember: false,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <AuthLayout
            title="Log in to your account"
            description="Enter your email and password below to log in"
        >
            <Head title="Log in" />

            <form className="flex flex-col gap-6" onSubmit={submit}>
                <div className="grid gap-6">

                    {/* EMAIL ADDRESS */}
                    <div className="grid gap-2">
                        <Label htmlFor="email" className="font-semibold text-slate-700">
                            Email address
                        </Label>

                        <Input
                            id="email"
                            type="email"
                            required
                            autoFocus
                            tabIndex={1}
                            autoComplete="email"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            placeholder="email@example.com"
                            className="border-slate-300 bg-slate-50 text-slate-800 placeholder:text-slate-400 focus-visible:border-teal-600 focus-visible:ring-teal-600"
                        />

                        <InputError message={errors.email} />
                    </div>

                    {/* PASSWORD */}
                    <div className="grid gap-2">
                        <div className="flex items-center justify-between">
                            <Label htmlFor="password" className="font-semibold text-slate-700">
                                Password
                            </Label>

                            {canResetPassword && (
                                <TextLink
                                    href={route('password.request')}
                                    className="ml-auto text-sm font-medium text-teal-700 hover:text-teal-800"
                                    tabIndex={5}
                                >
                                    Forgot password?
                                </TextLink>
                            )}
                        </div>

                        <Input
                            id="password"
                            type="password"
                            required
                            tabIndex={2}
                            autoComplete="current-password"
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                            placeholder="Password"
                            className="border-slate-300 bg-slate-50 text-slate-800 placeholder:text-slate-400 focus-visible:border-teal-600 focus-visible:ring-teal-600"
                        />

                        <InputError message={errors.password} />
                    </div>

                    {/* REMEMBER ME */}
                    <div className="flex items-center space-x-3">
                        <Checkbox
                            id="remember"
                            name="remember"
                            tabIndex={3}
                            checked={data.remember}
                            onCheckedChange={(checked) =>
                                setData('remember', checked === true)
                            }
                            className="border-slate-300 data-[state=checked]:border-teal-700 data-[state=checked]:bg-teal-700"
                        />

                        <Label
                            htmlFor="remember"
                            className="cursor-pointer text-sm font-medium text-slate-600"
                        >
                            Remember me
                        </Label>
                    </div>

                    {/* LOGIN BUTTON */}
                    <Button
                        type="submit"
                        className="mt-3 w-full bg-teal-700 font-semibold text-white shadow-sm transition-colors hover:bg-teal-800"
                        tabIndex={4}
                        disabled={processing}
                    >
                        {processing && (
                            <LoaderCircle className="mr-2 h-4 w-4 animate-spin" />
                        )}
                        Log in
                    </Button>
                </div>

                {/* REGISTER LINK */}
                <div className="text-center text-sm text-slate-500">
                    Don't have an account?{' '}
                    <TextLink
                        href={route('register')}
                        className="font-semibold text-teal-700 hover:text-teal-800"
                        tabIndex={5}
                    >
                        Sign up
                    </TextLink>
                </div>
            </form>

            {/* STATUS MESSAGE */}
            {status && (
                <div className="mt-4 text-center text-sm font-medium text-teal-700">
                    {status}
                </div>
            )}
        </AuthLayout>
    );
}
