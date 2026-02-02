import { Outlet } from "react-router-dom";
import { useAuth } from "./AuthProviders";

export default function NotProtected(){
    const {token} = useAuth()
    if(token){
        window.location.href = "/todo"
    }

    return <Outlet/>
}