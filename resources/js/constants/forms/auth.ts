import type {RegisterForm, LoginForm} from "@/types/auth";
export const INITIAL_REGISTER_FORM: RegisterForm = {
    name: '',
    // surname: '',
    email: '',
    password: '',
};

export const INITIAL_LOGIN_FORM: LoginForm = {
    email: '',
    password: '',
};

