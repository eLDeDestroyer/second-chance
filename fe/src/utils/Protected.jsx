import { Outlet } from "react-router-dom";
import { useAuth } from "./AuthProviders";

export default function Protected(){
    const {token} = useAuth()
    if(!token){
        window.location.href = "/login"
    }

    return <Outlet/>
}