import React, { useState } from 'react';
import axios from 'axios';

const ArticleForm = ({ categories }) => {
  const [title, setTitle] = useState('');
  const [categoryId, setCategoryId] = useState('');
  const [content, setContent] = useState('');
  const [image, setImage] = useState(null);
  
  // 1. Submit loading state to prevent double clicking
  const [isSubmitting, setIsSubmitting] = useState(false);
  
  const [message, setMessage] = useState(null);
  const [errors, setErrors] = useState({});

  const handleImageChange = (e) => {
    setImage(e.target.files[0]);
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    // Safety check: if already submitting, ignore the click
    if (isSubmitting) return;

    // Set submitting state to true (disables button and displays loading text/spinner)
    setIsSubmitting(true);
    setMessage(null);
    setErrors({});

    // Prepare form data for file uploads
    const formData = new FormData();
    formData.append('title', title);
    formData.append('category_id', categoryId);
    formData.append('content', content);
    if (image) {
      formData.append('image', image);
    }

    try {
      const response = await axios.post('/author/articles', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });

      setMessage({ type: 'success', text: 'Artikel berhasil disimpan!' });
      
      // Reset form fields
      setTitle('');
      setCategoryId('');
      setContent('');
      setImage(null);
      
    } catch (err) {
      console.error(err);
      if (err.response?.status === 429) {
        setMessage({ 
          type: 'error', 
          text: 'Request terlalu cepat. Sistem mendeteksi klik ganda, proses pengiriman data sedang berjalan.' 
        });
      } else if (err.response?.data?.errors) {
        setErrors(err.response.data.errors);
        setMessage({ type: 'error', text: 'Silakan periksa kembali isian formulir Anda.' });
      } else {
        setMessage({ 
          type: 'error', 
          text: err.response?.data?.message || 'Terjadi kesalahan saat menyimpan artikel.' 
        });
      }
    } finally {
      // Re-enable the submit button after request completes (whether success or error)
      setIsSubmitting(false);
    }
  };

  return (
    <div className="max-w-3xl mx-auto bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6 md:p-8 shadow-sm">
      <h2 className="text-xl font-bold text-gray-900 dark:text-white mb-6">Buat Artikel Baru</h2>

      {message && (
        <div className={`p-4 mb-6 rounded-xl text-sm font-medium ${
          message.type === 'success' 
            ? 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-450 border border-emerald-100 dark:border-emerald-900/30' 
            : 'bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-450 border border-red-100 dark:border-red-900/30'
        }`}>
          {message.text}
        </div>
      )}

      <form onSubmit={handleSubmit} className="space-y-6">
        {/* Title */}
        <div>
          <label htmlFor="title" className="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Judul Artikel</label>
          <input 
            type="text" 
            id="title"
            value={title} 
            onChange={(e) => setTitle(e.target.value)}
            disabled={isSubmitting} // Disable field during submission
            className="w-full rounded-xl border-gray-200 dark:border-gray-800 dark:bg-gray-950 dark:text-white focus:border-blue-500 focus:ring-blue-500 text-sm p-3 transition-colors duration-200" 
            placeholder="Tuliskan judul artikel yang menarik..."
            required 
          />
          {errors.title && <p className="text-red-500 text-xs mt-1">{errors.title[0]}</p>}
        </div>

        {/* Category */}
        <div>
          <label htmlFor="category" className="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
          <select 
            id="category"
            value={categoryId} 
            onChange={(e) => setCategoryId(e.target.value)}
            disabled={isSubmitting} // Disable during submission
            className="w-full rounded-xl border-gray-200 dark:border-gray-800 dark:bg-gray-950 dark:text-white focus:border-blue-500 focus:ring-blue-500 text-sm p-3 transition-colors duration-200"
            required
          >
            <option value="">-- Pilih Kategori --</option>
            {categories && categories.map((cat) => (
              <option key={cat.id} value={cat.id}>{cat.name}</option>
            ))}
          </select>
          {errors.category_id && <p className="text-red-500 text-xs mt-1">{errors.category_id[0]}</p>}
        </div>

        {/* Image File */}
        <div>
          <label htmlFor="image" className="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Gambar Cover</label>
          <input 
            type="file" 
            id="image"
            accept="image/*"
            onChange={handleImageChange}
            disabled={isSubmitting}
            className="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-600 dark:file:bg-gray-850 dark:file:text-gray-300 hover:file:bg-blue-100 transition-colors duration-200"
          />
          {errors.image && <p className="text-red-500 text-xs mt-1">{errors.image[0]}</p>}
        </div>

        {/* Content */}
        <div>
          <label htmlFor="content" className="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Konten Artikel</label>
          <textarea 
            id="content"
            rows="8"
            value={content} 
            onChange={(e) => setContent(e.target.value)}
            disabled={isSubmitting}
            className="w-full rounded-xl border-gray-200 dark:border-gray-800 dark:bg-gray-950 dark:text-white focus:border-blue-500 focus:ring-blue-500 text-sm p-3 transition-colors duration-200"
            placeholder="Tuliskan isi artikel lengkap di sini..."
            required
          />
          {errors.content && <p className="text-red-500 text-xs mt-1">{errors.content[0]}</p>}
        </div>

        {/* Submit Button */}
        <button 
          type="submit" 
          disabled={isSubmitting} // Disable button when submitting!
          className={`w-full py-3.5 px-4 rounded-xl text-white font-semibold text-sm transition-all duration-200 flex items-center justify-center space-x-2 ${
            isSubmitting 
              ? 'bg-blue-450 cursor-not-allowed opacity-75 shadow-inner' 
              : 'bg-blue-600 hover:bg-blue-700 hover:shadow-lg shadow-sm active:scale-[0.99]'
          }`}
        >
          {isSubmitting ? (
            <>
              {/* Spinner */}
              <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>Mengirim data...</span>
            </>
          ) : (
            <span>Simpan Artikel</span>
          )}
        </button>
      </form>
    </div>
  );
};

export default ArticleForm;
