import React, { useEffect, useState } from 'react'
import { api } from '../utils/api'

const Todo = () => {
    const [data,setData] = useState()
    const fetchData = async() => {
        const data = await api.get("/todo/get")
        setData(data.data.data)
        console.log(data.data.data)
    }


    useEffect(() => {
        fetchData()
    },[])

  return (
    <>
    <div className='container-fluid bg-secondary min-vh-100 justify-center align-items-center text-center d-flex'>
        <div className='card w-75 m-auto'>
            <div className='text-center text-white card-header bg-primary'>
                List Message
            </div>
            <div className='card-body'>
                <table className='table table-striped text-center'>
                    <thead className=''>
                        <tr className=''>
                            <th>No</th>
                            <th>User</th>
                            <th>Message</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        {
                            data?.map((item,index) => (
                                <>
                                    <tr>
                                        <th>{index + 1}</th>
                                        <td>{item.user.username}</td>
                                        <td>{item.message}.</td>
                                        <td>
                                            <div className='btn-group'>
                                            <button className='btn btn-danger' onClick={() => api.delete(`/todo/delete/${item.id}`)}>Delete</button>
                                            <a href={`/todo/${item.id}`} className='btn btn-success'>Detail</a>
                                            </div>
                                        </td>
                                    </tr>
                                </>
                            ))
                        }
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </>
  )
}

export default Todo
