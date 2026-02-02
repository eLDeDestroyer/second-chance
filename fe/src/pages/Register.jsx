import React, { useState } from 'react'
import { useAuth } from '../utils/AuthProviders'

const Register = () => {
    const [username, setUsername] = useState("")
    const [email, setEmail] = useState("")
    const [password, setPassword] = useState("")

    const {register} = useAuth()

  return (
    <>
        <div className='bg-secondary container-fluid min-vh-100 text-center align-items-center justify-content-center d-flex'>
            <div className='card w-50'>
                <div className='card-header'>
                    Register to your account
                </div>
                <div className='card-body text-start'>
                    <div>
                        <label htmlFor="">Username</label>
                        <input type="text" onChange={(e) => setUsername(e.target.value)}  className='form-control'/>
                    </div>
                    <div>
                        <label htmlFor="">Email</label>
                        <input type="email" onChange={(e) => setEmail(e.target.value)}  className='form-control'/>
                    </div>
                    <div>
                        <label htmlFor="">Password</label>
                        <input type="password" onChange={(e) => setPassword(e.target.value)}  className='form-control'/>
                    </div>
                   <div className='row text-center'>
                        <button className='btn btn-primary mt-4 w-50 m-auto' onClick={() => register(username, email, password)}>Register</button>
                        <a href='/login' className='text-secondary mt-3'>Login page</a>
                    </div>
                </div>
            </div>
        </div>
    </>
  )
}

export default Register
