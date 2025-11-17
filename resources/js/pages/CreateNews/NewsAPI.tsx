import axios from "axios";

const API = axios.create({
  baseURL: "http://localhost:8000/api",
  headers: { "Content-Type": "application/json" },
});

export const getNews = () => API.get("/news");
export const getNewsById = (id: number) => API.get(`/news/${id}`);
export const createNews = (data: any) => API.post("/news", data);
export const updateNews = (id: number, data: any) => API.put(`/news/${id}`, data);
export const deleteNews = (id: number) => API.delete(`/news/${id}`);
