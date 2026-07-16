import React, { useState, useEffect } from 'react';
import axios from 'axios';
import { 
  LineChart, 
  Line, 
  XAxis, 
  YAxis, 
  CartesianGrid, 
  Tooltip, 
  Legend, 
  ResponsiveContainer 
} from 'recharts';

const AuthorAnalytics = () => {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const fetchAnalytics = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await axios.get('/api/author/analytics');
      if (response.data && response.data.status === 'success') {
        setData(response.data.data);
      } else {
        throw new Error('Format respon API tidak valid.');
      }
    } catch (err) {
      console.error(err);
      setError(
        err.response?.data?.message || 
        'Gagal memuat data analitik. Silakan coba kembali beberapa saat lagi.'
      );
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchAnalytics();
  }, []);

  if (loading) {
    return (
      <div className="container mx-auto px-4 py-8 max-w-7xl animate-pulse space-y-8">
        {/* Header Skeleton */}
        <div className="space-y-3">
          <div className="h-4 bg-gray-200 dark:bg-gray-800 rounded w-24"></div>
          <div className="h-8 bg-gray-200 dark:bg-gray-800 rounded w-64"></div>
        </div>
        
        {/* Cards Skeleton */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {[...Array(4)].map((_, i) => (
            <div key={i} className="h-28 bg-gray-200 dark:bg-gray-800 rounded-2xl"></div>
          ))}
        </div>

        {/* Chart Skeleton */}
        <div className="h-80 bg-gray-200 dark:bg-gray-800 rounded-2xl"></div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="container mx-auto px-4 py-16 max-w-md text-center">
        <div className="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-100 dark:bg-red-950/30 text-red-600 dark:text-red-400 mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="w-6 h-6">
            <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
          </svg>
        </div>
        <h3 className="text-lg font-bold text-gray-900 dark:text-white mb-2">Gagal Memuat Analitik</h3>
        <p className="text-gray-600 dark:text-gray-400 text-sm mb-6">{error}</p>
        <button 
          onClick={fetchAnalytics}
          className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition-colors duration-200 shadow-sm shadow-blue-600/20"
        >
          Coba Lagi
        </button>
      </div>
    );
  }

  const { summary, trend } = data || {};

  return (
    <div className="container mx-auto px-4 py-8 max-w-7xl space-y-8">
      {/* Header */}
      <div className="border-b border-gray-100 pb-5 dark:border-gray-800">
        <span className="px-3 py-1 text-xs font-semibold uppercase tracking-wider text-indigo-650 bg-indigo-50 dark:bg-indigo-950/30 dark:text-indigo-400 rounded-full">
          Performa Penulis
        </span>
        <h1 className="mt-3 text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
          Dasbor Analitik Artikel Anda
        </h1>
        <p className="mt-2 text-gray-500 dark:text-gray-400 text-sm md:text-base">
          Pantau statistik pembaca, jumlah tulisan, dan perkembangan performa artikel Anda.
        </p>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {/* Card 1: Total Artikel */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h10.5m-9.75 3h9.75m1.125-9h.008v.008h-.008V7.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM5.625 7.5h.008v.008H5.625V7.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM12 21a9 9 0 110-18 9 9 0 010 18z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Artikel</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_articles ?? 0}</h3>
          </div>
        </div>

        {/* Card 2: Total Draft */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Draft Disimpan</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_drafts ?? 0}</h3>
          </div>
        </div>

        {/* Card 3: Total Views */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.754 9.043 9.043 0 0115.252-4.043 9.043 9.043 0 011.899 9.07 9.043 9.043 0 01-15.115 4.273z" />
              <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Pembaca (Views)</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_views?.toLocaleString('id-ID') ?? 0}</h3>
          </div>
        </div>

        {/* Card 4: Total Likes */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Suka (Likes)</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_likes?.toLocaleString('id-ID') ?? 0}</h3>
          </div>
        </div>
      </div>

      {/* Chart Section */}
      <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm">
        <h3 className="text-lg font-bold text-gray-900 dark:text-white mb-6">Tren Pembaca Bulanan</h3>
        
        {trend && trend.length > 0 ? (
          <div className="h-80 w-full">
            <ResponsiveContainer width="100%" height="100%">
              <LineChart
                data={trend}
                margin={{ top: 10, right: 30, left: 0, bottom: 0 }}
              >
                <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#E5E7EB" className="dark:stroke-gray-800" />
                <XAxis 
                  dataKey="month" 
                  tickLine={false} 
                  axisLine={false}
                  dy={10} 
                  style={{ fontSize: 12, fill: '#9CA3AF' }}
                />
                <YAxis 
                  tickLine={false} 
                  axisLine={false}
                  dx={-10}
                  style={{ fontSize: 12, fill: '#9CA3AF' }}
                />
                <Tooltip 
                  contentStyle={{ 
                    borderRadius: 12, 
                    boxShadow: '0 10px 15px -3px rgba(0,0,0,0.05)', 
                    border: '1px solid #F3F4F6',
                    backgroundColor: '#FFF' 
                  }}
                  itemStyle={{ color: '#4F46E5', fontWeight: 600 }}
                  labelStyle={{ color: '#111827', fontWeight: 700 }}
                />
                <Legend verticalAlign="top" height={36} iconType="circle" />
                <Line 
                  name="Views" 
                  type="monotone" 
                  dataKey="views" 
                  stroke="#4F46E5" 
                  strokeWidth={3} 
                  activeDot={{ r: 8, strokeWidth: 0 }} 
                  dot={{ r: 4, strokeWidth: 2, fill: '#FFF' }}
                />
              </LineChart>
            </ResponsiveContainer>
          </div>
        ) : (
          <div className="h-80 w-full flex items-center justify-center border border-dashed border-gray-250 dark:border-gray-800 rounded-xl">
            <p className="text-gray-400 text-sm">Belum ada data statistik pembaca bulanan.</p>
          </div>
        )}
      </div>
    </div>
  );
};

export default AuthorAnalytics;
