import Service from "@/services/AuthService";

export default function useAuth(){
    const login = async (payload:any) => {
        return await Service.AuthService.login(payload);
    }
    const logout = async () => {
        return await Service.AuthService.logout;
    }
    const createUserIRL = async(payload:any)=>{
        return await Service.AuthService.createUserIRL(payload);
    }
    const createUserDigital = async(payload:any)=>{
        return await Service.AuthService.createUserDigital(payload);
    }
    const verificarCuenta = async(token:string)=>{
        return await Service.AuthService.verificarCuenta(token);
    }
    const generatetoken = async(payload:any)=>{
        return await Service.AuthService.generateToken(payload);
    }
    const reclamarCuenta = async(payload:any)=>{
        return await Service.AuthService.reclamarCuenta(payload);
    }
 //   const hola = () => console.log("hola");
    return {login,logout,createUserIRL,createUserDigital,verificarCuenta,generatetoken,reclamarCuenta};
}