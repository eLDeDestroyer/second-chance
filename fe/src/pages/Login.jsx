import React, { useState } from 'react'
import { useAuth } from '../utils/AuthProviders'

const Login = () => {
  const [email, setEmail] = useState("")
  const [password, setPassword] = useState("")
  const {login, message, setMessage} = useAuth()
  if(message && message !== ""){
    alert(message)
  }
  return (
    <>
        <div className='bg-secondary container-fluid min-vh-100 text-center align-items-center justify-content-center d-flex'>
            <div className='card w-50'>
                <div className='card-header'>
                    Login to your account
                </div>
                <div className='card-body text-start'>
                    <div>
                        <label htmlFor="">Email</label>
                        <input type="email" onChange={(e) =>{ setEmail(e.target.value)
                                                                 setMessage("")}}  className='form-control'/>
                    </div>
                    <div>
                        <label htmlFor="">Password</label>
                        <input type="password" onChange={(e) =>{ setPassword(e.target.value)
                                                                 setMessage("")}}  className='form-control'/>
                    </div>
                    <div className='row text-center'>
                        <button className='btn btn-primary mt-4 w-50 m-auto' onClick={() => login(email,password)}>Login</button>
                        <a href='/register' className='text-secondary mt-3'>Register page</a>
                    </div>
                </div>
            </div>
        </div>
    </>
  )
}

export default Login
