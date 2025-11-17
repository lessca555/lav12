import React, { useEffect, useState } from "react";
import { useForm } from "react-hook-form";
import {
  getNews,
  createNews,
  updateNews,
  deleteNews,
} from "./NewsAPI";

type News = {
  id?: number;
  author_name: string;
  headline: string;
  description: string;
};

const NewsCrud: React.FC = () => {
  const [newsList, setNewsList] = useState<News[]>([]);
  const [editingId, setEditingId] = useState<number | null>(null);
  const { register, handleSubmit, reset } = useForm<News>();

  const fetchNews = async () => {
    const res = await getNews();
    setNewsList(res.data);
  };

  useEffect(() => {
    fetchNews();
  }, []);

  const onSubmit = async (data: News) => {
    try {
      if (editingId) {
        await updateNews(editingId, data);
        setEditingId(null);
      } else {
        await createNews(data);
      }
      reset();
      fetchNews();
    } catch (err: any) {
      alert(err.response?.data?.headline || "Validation failed");
    }
  };

  const onEdit = (news: News) => {
    reset(news);
    setEditingId(news.id!);
  };

  const onDelete = async (id: number) => {
    if (confirm("Delete this news?")) {
      await deleteNews(id);
      fetchNews();
    }
  };

  return (
    <div className="p-4 max-w-2xl mx-auto">
      <h1 className="text-2xl font-bold mb-4">News Management</h1>
      <form onSubmit={handleSubmit(onSubmit)} className="space-y-2 mb-6">
        <input {...register("author_name")} placeholder="Author Name" className="border p-2 w-full rounded" required />
        <input {...register("headline")} placeholder="Headline" className="border p-2 w-full rounded" required />
        <textarea {...register("description")} placeholder="Description" className="border p-2 w-full rounded" required />
        <button type="submit" className="cursor-pointer bg-blue-600 text-white px-4 py-2 rounded">
          {editingId ? "Update" : "Create"}
        </button>
      </form>

      <ul>
        {newsList.map((n) => (
          <li key={n.id} className="border p-3 mb-2 rounded flex justify-between">
            <div>
              <p className="font-bold">{n.headline}</p>
              <p className="text-sm text-gray-600">{n.author_name}</p>
              <p>{n.description}</p>
            </div>
            <div className="space-x-2">
              <button onClick={() => onEdit(n)} className="bg-yellow-400 px-2 py-1 rounded">Edit</button>
              <button onClick={() => onDelete(n.id!)} className="bg-red-500 px-2 py-1 text-white rounded">Delete</button>
            </div>
          </li>
        ))}
      </ul>
    </div>
  );
};

export default NewsCrud;
