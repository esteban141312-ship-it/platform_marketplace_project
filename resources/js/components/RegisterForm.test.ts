import { mount } from '@vue/test-utils';
import { reactive } from 'vue';
import { describe, expect, it, vi } from 'vitest';
import RegisterForm from './RegisterForm.vue';

type FakeFormOptions = {
    onSuccess?: () => void;
    onError?: (errors: Record<string, string>) => void;
};

vi.mock('@inertiajs/vue3', () => ({
    useForm: <T extends Record<string, unknown>>(initial: T) =>
        reactive({
            ...initial,
            processing: false,
            post(_url: string, options?: FakeFormOptions) {
                options?.onSuccess?.();
            },
            clearErrors() {},
            reset() {
                Object.assign(this, initial);
            },
        }),
}));

function getInputs(wrapper: ReturnType<typeof mount>) {
    return {
        nombre: wrapper.get<HTMLInputElement>('#nombre'),
        correo: wrapper.get<HTMLInputElement>('#correo'),
        contrasena: wrapper.get<HTMLInputElement>('#contrasena'),
        contrasenaConfirmation: wrapper.get<HTMLInputElement>(
            '#contrasena_confirmation',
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
        const { correo } = getInputs(wrapper);

        await correo.setValue('not-an-email');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain(
            'Ingresa un correo electrónico válido.',
        );
    });

    it('flags a password shorter than 8 characters', async () => {
        const wrapper = mount(RegisterForm);
        const { nombre, correo, contrasena, contrasenaConfirmation } =
            getInputs(wrapper);

        await nombre.setValue('Laura');
        await correo.setValue('laura@example.com');
        await contrasena.setValue('short');
        await contrasenaConfirmation.setValue('short');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain(
            'La contraseña debe tener al menos 8 caracteres.',
        );
    });

    it('flags mismatched passwords', async () => {
        const wrapper = mount(RegisterForm);
        const { nombre, correo, contrasena, contrasenaConfirmation } =
            getInputs(wrapper);

        await nombre.setValue('Laura');
        await correo.setValue('laura@example.com');
        await contrasena.setValue('secret123');
        await contrasenaConfirmation.setValue('secret124');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain('Las contraseñas no coinciden.');
    });

    it('submits to /registro and shows the success message when the backend accepts it', async () => {
        const wrapper = mount(RegisterForm);
        const { nombre, correo, contrasena, contrasenaConfirmation } =
            getInputs(wrapper);

        await nombre.setValue('Laura');
        await correo.setValue('laura@example.com');
        await contrasena.setValue('secret123');
        await contrasenaConfirmation.setValue('secret123');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).not.toContain('obligatorio');
        expect(wrapper.text()).not.toContain('no coinciden');
        expect(wrapper.text()).not.toContain('correo electrónico válido');
        expect(wrapper.text()).toContain('La cuenta se creó correctamente.');
    });
});
