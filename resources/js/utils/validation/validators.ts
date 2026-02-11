import { required, email, minLength, combine } from './rules';

// Pre-configured validators for common fields
export const authValidators = {
    name: combine(required('Name')),
    // surname: combine(required('Surname')),
    email: combine(required('Email'), email),
    password: combine(required('Password'), minLength(4)),
};

export const loginValidators = {
    email: combine(required('Email'), email),
    password: combine(required('Password'), minLength(4)),
};

export const taskValidators = {
    title: combine(required('Title')),
    description: combine(minLength(3)),
    category: combine(minLength(2)),
};

// You can create validators for other forms too
// export const profileValidators = {
//     name: combine(required('Name')),
//     bio: combine(minLength(10), maxLength(500)),
// };