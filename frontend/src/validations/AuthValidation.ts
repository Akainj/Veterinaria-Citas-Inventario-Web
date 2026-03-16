import rules, { validate } from '@/validations/rules';
import {User} from '@/data/RegistroCliente';
import { CampoForm } from '@/interfaces/CamposForm';
import {reactive} from 'vue';
export function loginValidator(){

}

export function registerValidator(formData:Record<string,string>){
    const errors: Record<string,string>={};
    
    Object.entries(formData).forEach(([key,value]) => {
       const result = validate(value,getRules(key,formData));
       if(!result.isValid){
        errors[key]=result.error;
       }
    });
    //console.log(errors);
    return {
        isValid: Object.keys(errors).length === 0,
        errors:errors
    }
    
}





function getRules(field: string,extraValues?:Record<string,any>){
    switch(field){
        case 'nombre':
            return [rules.rules.required,rules.rules.shouldbeOnlyWords]
        case 'email':
            return [rules.rules.required,rules.rules.email]
        case 'password':
            return [rules.rules.required,rules.rules.password]
        case 'passwordConfirmation':
            return [rules.rules.required,rules.rules.password,rules.rules.mustBeTheSame(extraValues?.password,'las contraseñas')] //revisar esto pq creo q va a fallar
        case 'telefono':
            return [rules.rules.required,rules.rules.phoneLength,rules.rules.phone]
        case 'colonia':
            return [rules.rules.required,rules.rules.shouldbeOnlyWords]
        case 'calle':
            return [rules.rules.required,rules.rules.shouldbeOnlyWords]
        case 'numero_exterior':
            return [rules.rules.required]
        case 'codigo_postal':
            return [rules.rules.required,rules.rules.number,rules.rules.min(4),rules.rules.max(6)]
        case 'municipio':
            return [rules.rules.required,rules.rules.shouldbeOnlyWords]
        case 'estado':
            return [rules.rules.required,rules.rules.shouldbeOnlyWords]
        default:
            return []
    }
    
}