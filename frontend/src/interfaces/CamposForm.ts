export interface CampoForm {
    label: string;
    modelKey: string;
    type: 'text' | 'number' | 'select' | 'email' | 'password' | 'date' | 'textarea';
    options?: string[];
    placeholder?: string;
    required?: boolean;
    disabled?: boolean;
    min?: number;
    max?: number;
    pattern?: string;
    rows?: number;
}

