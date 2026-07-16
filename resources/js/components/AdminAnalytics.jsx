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
  ResponsiveContainer,
  PieChart,
  Pie,
  Cell
} from 'recharts';

const COLORS = ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#06B6D4', '#8B5CF6', '#EC4899', '#3B82F6'];

const AdminAnalytics = () => {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const fetchAnalytics = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await axios.get('/api/admin/analytics');
      if (response.data && response.data.status === 'success') {
        setData(response.data.data);
      } else {
        throw new Error('Format respon API tidak valid.');
      }
    } catch (err) {
      console.error(err);
      setError(
        err.response?.data?.message || 
        'Gagal memuat data analitik global. Silakan coba kembali beberapa saat lagi.'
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

        {/* Charts Grid Skeleton */}
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <div className="lg:col-span-2 h-80 bg-gray-200 dark:bg-gray-800 rounded-2xl"></div>
          <div className="h-80 bg-gray-200 dark:bg-gray-800 rounded-2xl"></div>
        </div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="container mx-auto px-4 py-16 max-w-md text-center">
        <div className="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-100 dark:bg-red-950/20 text-red-600 dark:text-red-400 mb-4">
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

  const { summary, categories, trend } = data || {};

  return (
    <div className="container mx-auto px-4 py-8 max-w-7xl space-y-8">
      {/* Header */}
      <div className="border-b border-gray-100 pb-5 dark:border-gray-800">
        <span className="px-3 py-1 text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-400 rounded-full">
          Global Analytics
        </span>
        <h1 className="mt-3 text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
          Dasbor Analitik Admin
        </h1>
        <p className="mt-2 text-gray-500 dark:text-gray-400 text-sm md:text-base">
          Ikhtisar performa keseluruhan situs berita "The Daily Pulse".
        </p>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {/* Card 1: Total Views */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.754 9.043 9.043 0 0115.252-4.043 9.043 9.043 0 011.899 9.07 9.043 9.043 0 01-15.115 4.273z" />
              <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Akumulasi Views</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_views?.toLocaleString('id-ID') ?? 0}</h3>
          </div>
        </div>

        {/* Card 2: Total Likes */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Akumulasi Likes</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_likes?.toLocaleString('id-ID') ?? 0}</h3>
          </div>
        </div>

        {/* Card 3: Total Users */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A2.25 2.25 0 0112.75 21.5h-1.5a2.25 2.25 0 01-2.25-2.263V19.13m-2.625.372a9.336 9.336 0 01-4.122-.952 4.125 4.125 0 007.533-2.493M3.01 19.13a9.38 9.38 0 012.625.372M7.5 19.13v-.003c0-1.113.285-2.16.786-3.07M12 9a3 3 0 11-6 0 3 3 0 016 0zM21 9a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total User</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_users ?? 0}</h3>
          </div>
        </div>

        {/* Card 4: Total Articles */}
        <div className="relative overflow-hidden bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex items-center space-x-5">
          <div className="p-3.5 bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.8} stroke="currentColor" className="w-6 h-6">
              <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
          </div>
          <div>
            <p className="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Berita</p>
            <h3 className="text-2xl font-black text-gray-900 dark:text-white mt-1">{summary?.total_articles ?? 0}</h3>
          </div>
        </div>
      </div>

      {/* Charts Grid */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Trend Chart (Line) */}
        <div className="lg:col-span-2 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm">
          <h3 className="text-lg font-bold text-gray-900 dark:text-white mb-6">Tren Pengunjung Portal Berita</h3>
          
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
                    itemStyle={{ color: '#2563EB', fontWeight: 600 }}
                    labelStyle={{ color: '#111827', fontWeight: 700 }}
                  />
                  <Legend verticalAlign="top" height={36} iconType="circle" />
                  <Line 
                    name="Views Global" 
                    type="monotone" 
                    dataKey="views" 
                    stroke="#2563EB" 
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

        {/* Category Breakdown (Doughnut Chart) */}
        <div className="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-6 shadow-sm flex flex-col">
          <h3 className="text-lg font-bold text-gray-900 dark:text-white mb-6">Performa Kategori (Views)</h3>
          
          {categories && categories.length > 0 ? (
            <div className="flex-1 flex flex-col justify-center">
              <div className="h-56 w-full relative">
                <ResponsiveContainer width="100%" height="100%">
                  <PieChart>
                    <Pie
                      data={categories}
                      cx="50%"
                      cy="50%"
                      innerRadius={60}
                      outerRadius={80}
                      paddingAngle={4}
                      dataKey="views"
                    >
                      {categories.map((entry, index) => (
                        <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                      ))}
                    </Pie>
                    <Tooltip 
                      formatter={(value) => [`${value.toLocaleString('id-ID')} views`, 'Performa']}
                      contentStyle={{ 
                        borderRadius: 12, 
                        boxShadow: '0 10px 15px -3px rgba(0,0,0,0.05)', 
                        border: '1px solid #F3F4F6',
                        backgroundColor: '#FFF' 
                      }}
                    />
                  </PieChart>
                </ResponsiveContainer>
              </div>

              {/* Legends list */}
              <div className="grid grid-cols-2 gap-2 mt-4 max-h-24 overflow-y-auto pr-1">
                {categories.map((entry, index) => (
                  <div key={entry.name} className="flex items-center space-x-2 text-xs text-gray-600 dark:text-gray-400">
                    <span 
                      className="w-2.5 h-2.5 rounded-full flex-shrink-0" 
                      style={{ backgroundColor: COLORS[index % COLORS.length] }}
                    />
                    <span className="truncate">{entry.name}</span>
                  </div>
                ))}
              </div>
            </div>
          ) : (
            <div className="flex-1 h-56 flex items-center justify-center border border-dashed border-gray-250 dark:border-gray-800 rounded-xl">
              <p className="text-gray-400 text-sm">Belum ada data performa kategori.</p>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default AdminAnalytics;
