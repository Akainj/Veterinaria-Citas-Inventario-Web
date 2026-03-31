import {CampoForm} from "../interfaces/CamposForm";

export const camposTrabajador: CampoForm[] =[
        {
            label: 'Nombre',
            modelKey: 'nombre',
            type: 'text',
            required: true,
            placeholder: 'Ingresa tu nombre'
        },
        {
        label: 'Teléfono',
            modelKey: 'telefono',
            type: 'text',
            required: true,
            placeholder: 'Ingresa tu telefono'
        },
        {
            label: 'Email',
            modelKey: 'email',
            type: 'email',
            required: true,
            placeholder: 'Ingresa tu email'
        },
];