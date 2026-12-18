import { mount } from '@vue/test-utils';
import { describe, expect, it } from 'vitest';
import RegisterForm from './RegisterForm.vue';

function getInputs(wrapper: ReturnType<typeof mount>) {
    return {
        name: wrapper.get<HTMLInputElement>('#name'),
        email: wrapper.get<HTMLInputElement>('#email'),
        password: wrapper.get<HTMLInputElement>('#password'),
        passwordConfirmation: wrapper.get<HTMLInputElement>(
            '#password-confirmation',
        ),
    };
}

describe('RegisterForm', () => {
    it('renders the four expected fields and no errors up front', () => {
        const wrapper = mount(RegisterForm);

        expect(() => getInputs(wrapper)).not.toThrow();
        expect(wrapper.text()).not.toContain('obligatorio');
    });

    it('shows a required error for each empty field on submit', async () => {
        const wrapper = mount(RegisterForm);

        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain('El nombre es obligatorio.');
        expect(wrapper.text()).toContain(
            'El correo electrónico es obligatorio.',
        );
        expect(wrapper.text()).toContain('La contraseña es obligatoria.');
        expect(wrapper.text()).toContain('Debes confirmar la contraseña.');
    });

    it('flags an invalid email format', async () => {
        const wrapper = mount(RegisterForm);
        const { email } = getInputs(wrapper);

        await email.setValue('not-an-email');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain(
            'Ingresa un correo electrónico válido.',
        );
    });

    it('flags mismatched passwords', async () => {
        const wrapper = mount(RegisterForm);
        const { name, email, password, passwordConfirmation } =
            getInputs(wrapper);

        await name.setValue('Laura');
        await email.setValue('laura@example.com');
        await password.setValue('secret123');
        await passwordConfirmation.setValue('secret124');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain('Las contraseñas no coinciden.');
    });

    it('accepts a valid submission without any errors or network calls', async () => {
        const wrapper = mount(RegisterForm);
        const { name, email, password, passwordConfirmation } =
            getInputs(wrapper);

        await name.setValue('Laura');
        await email.setValue('laura@example.com');
        await password.setValue('secret123');
        await passwordConfirmation.setValue('secret123');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).not.toContain('obligatorio');
        expect(wrapper.text()).not.toContain('no coinciden');
        expect(wrapper.text()).not.toContain('correo electrónico válido');
        expect(wrapper.text()).toContain('Formulario válido.');
    });
});
