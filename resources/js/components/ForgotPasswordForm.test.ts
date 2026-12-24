import { mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import ForgotPasswordForm from './ForgotPasswordForm.vue';

describe('ForgotPasswordForm', () => {
    beforeEach(() => {
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('renders the email field and no errors up front', () => {
        const wrapper = mount(ForgotPasswordForm);

        expect(() => wrapper.get('#email')).not.toThrow();
        expect(wrapper.text()).not.toContain('obligatorio');
        expect(wrapper.text()).not.toContain('¡Enlace enviado!');
    });

    it('shows a required error when submitted empty', async () => {
        const wrapper = mount(ForgotPasswordForm);

        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain(
            'El correo electrónico es obligatorio.',
        );
    });

    it('flags an invalid email format', async () => {
        const wrapper = mount(ForgotPasswordForm);

        await wrapper.get('#email').setValue('not-an-email');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain(
            'Ingresa un correo electrónico válido',
        );
    });

    it('shows the confirmation panel with a masked email on valid submission', async () => {
        const wrapper = mount(ForgotPasswordForm);

        await wrapper.get('#email').setValue('laura@example.com');
        await wrapper.find('form').trigger('submit');

        expect(wrapper.text()).toContain('¡Enlace enviado!');
        expect(wrapper.text()).toContain('la***@example.com');
        expect(wrapper.text()).not.toContain('laura@example.com');
    });

    it('disables resend during the cooldown and re-enables it afterwards', async () => {
        const wrapper = mount(ForgotPasswordForm);

        await wrapper.get('#email').setValue('laura@example.com');
        await wrapper.find('form').trigger('submit');

        const resendButton = wrapper.get('button[type="button"]');
        expect(resendButton.attributes('disabled')).toBeDefined();
        expect(resendButton.text()).toContain('Reenviar enlace (01:00)');

        vi.advanceTimersByTime(60_000);
        await wrapper.vm.$nextTick();

        expect(resendButton.attributes('disabled')).toBeUndefined();
        expect(resendButton.text()).toBe('Reenviar enlace');
    });
});
