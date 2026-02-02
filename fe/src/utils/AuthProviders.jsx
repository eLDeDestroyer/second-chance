import { createContext, useContext, useEffect, useState } from "react";
import { api } from "./api";
import { useNavigate } from "react-router-dom";


export const AuthContext = createContext(null)

export function AuthProvider({children}){
    const [message,setMessage] = useState("")
    const token = localStorage.getItem("token")

    const login = async(email, password) => {
        try{
            const data = await api.post("/auth/login",{email, password})
            localStorage.setItem("token", data.data.data)
            window.location.href = "/todo"
        }catch(e){
            setMessage(e.response.data.error)
            console.log(e.response.data.error)
        }  
    }

    const register = async(username, email, password) => {
        const data = await api.post("/auth/register",{username, email, password})
        window.location.href = "/todo"
        localStorage.setItem("token", data.data.data)
        setMessage(e.response.data.error)
        console.log(e.response.data.error)
    }

    return(
        <AuthContext.Provider value={{token, login, register, message, setMessage}}>
            {children}
        </AuthContext.Provider>
    )
}

export function useAuth(){
    const context = useContext(AuthContext)
    if(!context){
        throw new Error("error context")
    }
    return context;
}