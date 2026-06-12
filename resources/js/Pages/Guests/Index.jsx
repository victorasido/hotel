import React, { useState } from 'react';
import { Head } from '@inertiajs/react';
import { 
  Building2, 
  Search, 
  Edit3, 
  BarChart2, 
  ClipboardList, 
  Users, 
  LogOut,
  Users as UsersIcon,
  Shield,
  BadgeInfo,
  Megaphone,
  Save,
  Clock,
  Edit,
  Trash2
} from 'lucide-react';

const GuestsIndex = ({ guests, kpi }) => {
  const [announcementActive, setAnnouncementActive] = useState(true);

  return (
    <div className="flex h-screen bg-gray-50 font-sans text-gray-800">
      <Head title="Manajemen Pengguna" />

      {/* SIDEBAR */}
      <div className="w-64 bg-gray-900 text-gray-300 flex flex-col justify-between flex-shrink-0">
        <div>
          {/* Logo Section */}
          <div className="p-6 flex items-center gap-3">
            <div className="bg-purple-600 p-2 rounded-lg">
              <Building2 size={24} className="text-white" />
            </div>
            <span className="text-white font-bold text-xl tracking-wide">PPKD Hotel</span>
          </div>

          {/* User Profile Snippet */}
          <div className="px-6 pb-6 border-b border-gray-800">
            <div className="flex items-center gap-2 mb-1">
              <div className="w-2 h-2 rounded-full bg-teal-400"></div>
              <span className="text-white text-sm font-medium">superadmin@hotel.com</span>
            </div>
            <div className="text-teal-400 text-xs tracking-widest font-semibold ml-4">SUPERADMIN</div>
          </div>

          {/* Navigation Menu */}
          <div className="p-6">
            <div className="mb-6">
              <div className="text-xs uppercase text-gray-500 font-semibold mb-3 tracking-wider">Menu</div>
              <nav className="flex flex-col gap-1">
                <a href="/rooms" className="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                  <Search size={18} />
                  <span className="text-sm font-medium">Ketersediaan Kamar</span>
                </a>
                <a href="/reservations" className="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                  <Edit3 size={18} />
                  <span className="text-sm font-medium">Log Book</span>
                </a>
              </nav>
            </div>

            <div>
              <div className="text-xs uppercase text-gray-500 font-semibold mb-3 tracking-wider">Administrator</div>
              <nav className="flex flex-col gap-1">
                <a href="/reservations" className="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                  <BarChart2 size={18} />
                  <span className="text-sm font-medium">Dashboard</span>
                </a>
                <a href="/reservations" className="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                  <ClipboardList size={18} />
                  <span className="text-sm font-medium">List Reservasi</span>
                </a>
                <a href="/guests" className="flex items-center justify-between px-3 py-2 rounded-lg bg-gray-800 text-white transition-colors">
                  <div className="flex items-center gap-3">
                    <Users size={18} />
                    <span className="text-sm font-medium">User Management</span>
                  </div>
                  <div className="w-1.5 h-1.5 rounded-full bg-purple-500"></div>
                </a>
                <a href="/settings" className="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                  <Building2 size={18} />
                  <span className="text-sm font-medium">Profil Hotel</span>
                </a>
              </nav>
            </div>
          </div>
        </div>

        {/* Bottom Section */}
        <div className="p-6 border-t border-gray-800">
          <div className="text-xs text-gray-500 mb-4 font-medium">VERSI 1.8</div>
          <button className="flex items-center gap-3 text-sm font-medium text-gray-400 hover:text-white transition-colors w-full">
            <LogOut size={18} />
            Logout
          </button>
        </div>
      </div>

      {/* MAIN CONTENT */}
      <div className="flex-1 overflow-y-auto p-8">
        
        {/* A. PAGE HEADER */}
        <div className="flex justify-between items-start mb-8">
          <div>
            <h1 className="text-2xl font-bold text-gray-900 mb-1">Manajemen Pengguna</h1>
            <p className="text-gray-500 text-sm">Kelola akses, role, dan informasi akun staf hotel.</p>
          </div>
          <button className="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-sm">
            + Tambah Pengguna
          </button>
        </div>

        {/* B. SUMMARY CARDS */}
        <div className="grid grid-cols-3 gap-6 mb-6">
          <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div className="bg-blue-50 p-3 rounded-lg text-blue-600">
              <UsersIcon size={24} />
            </div>
            <div>
              <p className="text-sm text-gray-500 font-medium">Total Akun</p>
              <p className="text-2xl font-bold text-gray-900">{kpi?.total || 4}</p>
            </div>
          </div>
          
          <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div className="bg-purple-50 p-3 rounded-lg text-purple-600">
              <Shield size={24} />
            </div>
            <div>
              <p className="text-sm text-gray-500 font-medium">Admin & Superadmin</p>
              <p className="text-2xl font-bold text-gray-900">{kpi?.admins || 2}</p>
            </div>
          </div>

          <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div className="bg-green-50 p-3 rounded-lg text-green-600">
              <BadgeInfo size={24} />
            </div>
            <div>
              <p className="text-sm text-gray-500 font-medium">Resepsionis</p>
              <p className="text-2xl font-bold text-gray-900">{kpi?.receptionists || 2}</p>
            </div>
          </div>
        </div>

        {/* C. ANNOUNCEMENT SECTION */}
        <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
          <div className="flex items-center gap-3 mb-4">
            <div className="bg-red-50 p-2 rounded-lg text-red-600">
              <Megaphone size={20} />
            </div>
            <div>
              <h2 className="text-base font-bold text-gray-900">Manajemen Pengumuman (Running Text)</h2>
              <p className="text-sm text-gray-500">Tampilkan pesan peringatan sistem untuk Admin & Resepsionis.</p>
            </div>
          </div>
          
          <textarea 
            className="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-700 resize-none focus:outline-none cursor-not-allowed"
            rows="3"
            readOnly
            defaultValue="Kami memohon maaf atas ketidaknyamanan yang terjadi terkait kendala teknis pada website kami pada tanggal 17 Maret 2026. Saat ini, seluruh gangguan sistem telah berhasil diperbaiki dan layanan telah kembali beroperasi dengan normal. Terima kasih atas kesabaran Anda."
          ></textarea>

          <div className="flex justify-between items-center mt-4">
            <label className="flex items-center gap-2 cursor-pointer">
              <input 
                type="checkbox" 
                checked={announcementActive}
                onChange={() => setAnnouncementActive(!announcementActive)}
                className="w-4 h-4 accent-red-600 rounded border-gray-300 focus:ring-red-500"
              />
              <span className="text-sm font-medium text-gray-700">Aktifkan Pengumuman</span>
            </label>
            <button className="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
              <Save size={16} />
              Simpan Pengumuman
            </button>
          </div>
        </div>

        {/* D. USER TABLE SECTION */}
        <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
          
          {/* Top Bar */}
          <div className="flex justify-between items-center mb-6">
            <h2 className="text-lg font-bold text-gray-900">Daftar Akun</h2>
            <div className="relative">
              <input 
                type="text" 
                placeholder="Cari email, nama, role..." 
                className="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
              />
              <Search size={16} className="absolute left-3 top-2.5 text-gray-400" />
            </div>
          </div>

          {/* Filter Tabs */}
          <div className="flex items-center gap-2 mb-6 text-sm">
            <span className="text-gray-400 font-semibold text-xs tracking-wider mr-2">ROLE:</span>
            <button className="bg-indigo-600 text-white px-4 py-1.5 rounded-full font-medium">Semua</button>
            <button className="text-gray-600 hover:bg-gray-100 px-4 py-1.5 rounded-full font-medium transition-colors">Admin</button>
            <button className="text-gray-600 hover:bg-gray-100 px-4 py-1.5 rounded-full font-medium transition-colors">Resepsionis</button>
            <button className="text-gray-600 hover:bg-gray-100 px-4 py-1.5 rounded-full font-medium transition-colors">Superadmin</button>
          </div>

          {/* Table */}
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="border-b border-gray-200">
                  <th className="py-3 text-xs uppercase text-gray-400 font-semibold tracking-wider">Nama Lengkap</th>
                  <th className="py-3 text-xs uppercase text-gray-400 font-semibold tracking-wider">Email</th>
                  <th className="py-3 text-xs uppercase text-gray-400 font-semibold tracking-wider">Role Akses</th>
                  <th className="py-3 text-xs uppercase text-gray-400 font-semibold tracking-wider">Bergabung Sejak</th>
                  <th className="py-3 text-xs uppercase text-gray-400 font-semibold tracking-wider text-right">Aksi</th>
                </tr>
              </thead>
              <tbody>
                {guests && guests.length > 0 ? guests.map((guest, idx) => {
                  
                  // Simple logic to map the DB guest data to the UI mockup style
                  const initial = guest.name.substring(0,1).toUpperCase();
                  const roleName = guest.role?.name === 'admin' ? 'Admin' : (guest.role?.name === 'superadmin' ? 'Superadmin' : 'Resepsionis');
                  
                  // Colors based on role
                  let avatarBg = 'bg-purple-600';
                  let badgeBg = 'bg-green-50 border-green-100';
                  let badgeDot = 'bg-green-500';
                  let badgeText = 'text-green-700';

                  if(roleName === 'Admin' || roleName === 'Superadmin') {
                      avatarBg = 'bg-blue-600';
                      badgeBg = 'bg-blue-50 border-blue-100';
                      badgeDot = 'bg-blue-500';
                      badgeText = 'text-blue-700';
                  }

                  return (
                    <tr key={guest.id || idx} className="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                      <td className="py-4">
                        <div className="flex items-center gap-3">
                          <div className={`w-8 h-8 rounded-full ${avatarBg} text-white flex items-center justify-center font-bold text-sm`}>{initial}</div>
                          <span className="font-semibold text-gray-900 text-sm">{guest.name}</span>
                        </div>
                      </td>
                      <td className="py-4 text-sm text-gray-600">{guest.email}</td>
                      <td className="py-4">
                        <div className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border ${badgeBg}`}>
                          <div className={`w-1.5 h-1.5 rounded-full ${badgeDot}`}></div>
                          <span className={`text-xs font-semibold ${badgeText}`}>{roleName}</span>
                        </div>
                      </td>
                      <td className="py-4 text-sm text-gray-600">{new Date(guest.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})}</td>
                      <td className="py-4">
                        <div className="flex items-center justify-end gap-2">
                          <button className="flex items-center gap-1.5 px-3 py-1.5 border border-gray-200 rounded-md text-gray-600 hover:bg-gray-50 transition-colors text-xs font-medium">
                            <Clock size={14} /> Aktivitas
                          </button>
                          <button className="flex items-center gap-1.5 px-3 py-1.5 border border-gray-200 rounded-md text-gray-600 hover:bg-gray-50 transition-colors text-xs font-medium">
                            <Edit size={14} /> Edit
                          </button>
                          <button className="p-1.5 text-gray-400 hover:text-red-600 transition-colors">
                            <Trash2 size={16} />
                          </button>
                        </div>
                      </td>
                    </tr>
                  )
                }) : (
                  <tr>
                    <td colSpan="5" className="text-center py-8 text-gray-500">Tidak ada data akun.</td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  );
};

export default GuestsIndex;
