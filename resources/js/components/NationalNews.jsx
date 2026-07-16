import React, { useState, useEffect } from 'react';
import axios from 'axios';

const NationalNews = () => {
  const [news, setNews] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const fetchNews = async () => {
    setLoading(true);
    setError(null);
    try {
      // Fetch news from the Laravel backend endpoint
      const response = await axios.get('/api/national-news');
      if (response.data && response.data.status === 'success') {
        setNews(response.data.data);
      } else {
        throw new Error('Respon API tidak valid.');
      }
    } catch (err) {
      console.error(err);
      setError(
        err.response?.data?.message || 
        'Gagal memuat berita nasional. Silakan periksa koneksi Anda dan coba lagi.'
      );
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchNews();
  }, []);

  // Format date to local Indonesian format
  const formatDate = (dateString) => {
    try {
      const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric', 
        hour: '2-digit', 
        minute: '2-digit' 
      };
      return new Date(dateString).toLocaleDateString('id-ID', options) + ' WIB';
    } catch (e) {
      return dateString;
    }
  };

  return (
    <div className="container mx-auto px-4 py-8 max-w-7xl">
      {/* Header Section */}
      <div className="mb-8 border-b border-gray-100 pb-5 dark:border-gray-800">
        <span className="px-3 py-1 text-xs font-semibold uppercase tracking-wider text-blue-600 bg-blue-50 rounded-full dark:bg-blue-900/30 dark:text-blue-400">
          Berita Terkini
        </span>
        <h1 className="mt-3 text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
          Portal Berita Nasional
        </h1>
        <p className="mt-2 text-gray-500 dark:text-gray-400 max-w-2xl text-sm md:text-base">
          Jaringan berita terpopuler yang dihimpun secara otomatis dari RSS Feed resmi ANTARA News.
        </p>
      </div>

      {/* Loading Skeleton State */}
      {loading && (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {[...Array(6)].map((_, i) => (
            <div 
              key={i} 
              className="animate-pulse bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-850 overflow-hidden shadow-sm"
            >
              <div className="h-48 bg-gray-200 dark:bg-gray-800"></div>
              <div className="p-6 space-y-4">
                <div className="h-4 bg-gray-200 dark:bg-gray-800 rounded w-1/4"></div>
                <div className="h-6 bg-gray-200 dark:bg-gray-800 rounded w-3/4"></div>
                <div className="space-y-2">
                  <div className="h-4 bg-gray-200 dark:bg-gray-800 rounded w-full"></div>
                  <div className="h-4 bg-gray-200 dark:bg-gray-800 rounded w-5/6"></div>
                </div>
                <div className="h-10 bg-gray-200 dark:bg-gray-800 rounded-xl w-full pt-4"></div>
              </div>
            </div>
          ))}
        </div>
      )}

      {/* Error Message Card */}
      {error && !loading && (
        <div className="max-w-md mx-auto text-center py-12 px-6 bg-red-50 dark:bg-red-950/20 rounded-2xl border border-red-100 dark:border-red-900/30">
          <div className="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 mb-4">
            <svg 
              xmlns="http://www.w3.org/2000/svg" 
              fill="none" 
              viewBox="0 0 24 24" 
              strokeWidth={1.5} 
              stroke="currentColor" 
              className="w-6 h-6"
            >
              <path 
                strokeLinecap="round" 
                strokeLinejoin="round" 
                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" 
              />
            </svg>
          </div>
          <h3 className="text-lg font-bold text-gray-900 dark:text-white mb-2">Gagal Memuat Berita</h3>
          <p className="text-gray-600 dark:text-gray-400 text-sm mb-6">{error}</p>
          <button 
            onClick={fetchNews}
            className="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition-colors duration-200 shadow-sm hover:shadow-lg"
          >
            Coba Lagi
          </button>
        </div>
      )}

      {/* Empty State */}
      {!loading && !error && news.length === 0 && (
        <div className="text-center py-16">
          <p className="text-gray-500 dark:text-gray-400">Tidak ada berita nasional saat ini.</p>
        </div>
      )}

      {/* News Grid Layout */}
      {!loading && !error && news.length > 0 && (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {news.map((item, index) => (
            <article 
              key={index} 
              className="group flex flex-col bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-xl hover:border-blue-200 dark:hover:border-blue-900 hover:scale-[1.01] transition-all duration-300"
            >
              {/* Image Thumbnail with Fallback */}
              <div className="relative h-48 md:h-52 w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                {item.image ? (
                  <img 
                    src={item.image} 
                    alt={item.title}
                    className="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                    loading="lazy"
                  />
                ) : (
                  <div className="flex flex-col items-center justify-center w-full h-full text-gray-400 dark:text-gray-600">
                    <svg 
                      xmlns="http://www.w3.org/2000/svg" 
                      fill="none" 
                      viewBox="0 0 24 24" 
                      strokeWidth={1.2} 
                      stroke="currentColor" 
                      className="w-12 h-12 mb-2"
                    >
                      <path 
                        strokeLinecap="round" 
                        strokeLinejoin="round" 
                        d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h10.5m-9.75 3h9.75m1.125-9h.008v.008h-.008V7.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM5.625 7.5h.008v.008H5.625V7.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM12 21a9 9 0 110-18 9 9 0 010 18z" 
                      />
                    </svg>
                    <span className="text-xs uppercase tracking-wider font-semibold">The Daily Pulse</span>
                  </div>
                )}
                {/* Author / Creator Badge */}
                <div className="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-xs px-2.5 py-1 rounded-full font-medium shadow-sm">
                  {item.creator}
                </div>
              </div>

              {/* Card Body */}
              <div className="flex-1 flex flex-col p-6">
                {/* Publication Date */}
                <div className="flex items-center text-xs text-gray-400 dark:text-gray-500 mb-3">
                  <svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    strokeWidth={1.5} 
                    stroke="currentColor" 
                    className="w-3.5 h-3.5 mr-1.5"
                  >
                    <path 
                      strokeLinecap="round" 
                      strokeLinejoin="round" 
                      d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" 
                    />
                  </svg>
                  {formatDate(item.pubDate)}
                </div>

                {/* Title */}
                <h3 className="text-lg font-bold text-gray-900 dark:text-white line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-200 mb-3 leading-snug">
                  {item.title}
                </h3>

                {/* Summary Description */}
                <p className="text-gray-600 dark:text-gray-300 text-sm line-clamp-3 mb-6 flex-1">
                  {item.summary || item.description}
                </p>

                {/* Baca Selengkapnya Button */}
                <a 
                  href={item.link} 
                  target="_blank" 
                  rel="noopener noreferrer"
                  className="w-full inline-flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-blue-600 dark:bg-gray-800 dark:hover:bg-blue-700 text-gray-700 hover:text-white dark:text-gray-200 dark:hover:text-white font-medium rounded-xl text-sm transition-all duration-200 border border-gray-100 dark:border-gray-750 group/btn shadow-sm"
                >
                  Baca Selengkapnya
                  <svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    strokeWidth={2} 
                    stroke="currentColor" 
                    className="w-4 h-4 ml-1.5 transform group-hover/btn:translate-x-0.5 transition-transform duration-200"
                  >
                    <path 
                      strokeLinecap="round" 
                      strokeLinejoin="round" 
                      d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" 
                    />
                  </svg>
                </a>
              </div>
            </article>
          ))}
        </div>
      )}
    </div>
  );
};

export default NationalNews;
