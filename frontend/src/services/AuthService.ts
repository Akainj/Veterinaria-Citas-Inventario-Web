
import {fetchWithoutVerifying, fetchWithVerifying} from './api2';

 const AuthService = {
    login(payload:any) {
        return fetchWithoutVerifying('auth/login').post(payload).json();
    },
    logout() {
        
    },
    createUserIRL(payload:any){
        return fetchWithVerifying('auth/createUserirl').post(payload).json();
    },
    createUserDigital(payload:any){
        return fetchWithoutVerifying('auth/createUserdigital').post(payload).json();
    },
    createTrabajador(){

    },
    verificarCuenta(token:string){
        return fetchWithoutVerifying('auth/verificarcuenta',{
            headers: {
                'token': token
            }
        }).patch().json();
    },
    generateToken(paiload:any){
        return fetchWithoutVerifying('auth/generatetoken').post(paiload).json();
    },
    verificartoken(token:string){
        return fetchWithoutVerifying('auth/verificarToken',{
            headers: {
                'token': token
            }
        }).post().json();
    },
    recuperarPassword(){

    },
    reclamarCuenta(payload:any){
        return fetchWithoutVerifying('auth/reclamarcuenta').post(payload).json();
    },
    setContraseña(){

    }

};

export default {AuthService}