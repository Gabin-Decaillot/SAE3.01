export class PasswordValidator {
    public static validate(password: string): boolean {
        const regexp = new RegExp(/[0-9]+/);
        return password.length >= 8 && regexp.test(password);
    }
}