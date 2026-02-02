import React from 'react'

const AddTodo = () => {
  return (
    <>
        <div className='bg-secondary container-fluid min-vh-100 text-center d-flex align-items-center justify-content-center'>
            <div className='card text-center w-50'>
                <div className='card-header bg-primary text-white'>
                    Add Todos
                </div>
                <div className='card-body text-start'>
                    <div>
                        <label htmlFor="">Message</label>
                        <textarea name="" id="" className='form-control'></textarea>
                    </div>
                    <div className='mt-3'>
                        <label htmlFor="">File</label>
                        <input type="file" className='form-control'/>
                    </div>
                    <div className='row'>
                        <button className='m-auto w-50 btn btn-primary mt-5'>Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </>
  )
}

export default AddTodo
