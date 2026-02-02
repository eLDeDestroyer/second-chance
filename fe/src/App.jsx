import { useState } from 'react'
import reactLogo from './assets/react.svg'
import viteLogo from '/vite.svg'
import './App.css'
import { createBrowserRouter, RouterProvider } from 'react-router-dom'
import Login from './pages/Login'
import Register from './pages/Register'
import { AuthProvider } from './utils/AuthProviders'
import AddTodo from './pages/AddTodo'
import Todo from './pages/Todo'
import TodoDetail from './pages/TodoDetail'
import Protected from './utils/Protected'
import NotProtected from './utils/NotProtected'

function App() {
  const router = createBrowserRouter([
    {
      path:"/",
      element:<NotProtected/>,
      children: [
            {
              path:"/login",
              element:<Login/>
            },
            {
              path:"/register",
              element:<Register/>
            },
      ]
    },
    {
      path: "/",
      element: <Protected/>,
      children: [
          {
            path:"/add",
            element:<AddTodo/>
          },
          {
            path:"/todo",
            element:<Todo/>
          },
          {
            path:"/todo/:id",
            element:<TodoDetail/>
          }
      ]
    }
  ])

  return (
    <>
    <AuthProvider>
      <RouterProvider router={router} />
    </AuthProvider>
    </>
  )
}

export default App
