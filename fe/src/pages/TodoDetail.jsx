import React, { useEffect, useState } from 'react'
import { useParams } from 'react-router-dom'
import { api } from '../utils/api'

const TodoDetail = () => {
    const {id} = useParams()
    const [data,setData] = useState()

    const fetchData = async() => {
        const data = await api.get(`/todo/get/${id}`)
        setData(data.data.data)
        console.log(data.data.data)
    }

    useEffect(() => {
        fetchData()
    },[])
  return (
    <>
        <div className='container-fluid bg-secondary min-vh-100 d-flex text-center align-items-center justify-content-center'>
            <div className='card text-start w-50'>
                <div className='card-header bg-primary text-white fs-3'>
                    Detail Todo
                </div>
                <div className='card-body'>
                    <div>
                        <p className='fs-5'>{data?.message}</p>
                        <p className='fst-italic'>Mr. {data?.user.username}</p>
                    </div>
                    <div className='row mt-4'>
                        <button className='btn btn-danger col-auto' onClick={() => api.delete(`/todo/delete/${data?.id}`)}>Delete</button>
                        <a href={`http://localhost:8000/api/todo/download/${data?.id}`} className='btn btn-primary col-auto ms-auto'>Download File</a>
                    </div>
                </div>
            </div>
        </div>
    </>
  )
}

export default TodoDetail
