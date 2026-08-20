<x-dashboard>

    <div x-show="$store.nav.tab === 'profile'" x-data="{
                        name: 'Dimas Prasetyo',
                        email: 'dimas.prasetyo@email.com',
                        bio: 'Penulis konten teknologi & tutorial pemrograman. Suka ngoprek framework baru dan berbagi lewat tulisan.',
                        website: 'https://dimasprasetyo.dev',
                        avatarPreview: null,
                        editMode: false,
                        saving: false,
                        savedToast: false,
                        draft: {},
                        avatarSrc() {
                            return this.editMode ? this.draft.avatarPreview : this.avatarPreview
                        },
                        startEdit() {
                            this.draft = {
                                name: this.name,
                                email: this.email,
                                bio: this.bio,
                                website: this.website,
                                avatarPreview: this.avatarPreview
                            }
                            this.editMode = true
                        },
                        cancelEdit() {
                            this.editMode = false
                        },
                        onAvatarChange(e) {
                            const file = e.target.files[0]
                            if (!file) return
                            const reader = new FileReader()
                            reader.onload = () => { this.draft.avatarPreview = reader.result }
                            reader.readAsDataURL(file)
                        },
                        saveProfile() {
                            this.saving = true
                            setTimeout(() => {
                                this.name = this.draft.name
                                this.email = this.draft.email
                                this.bio = this.draft.bio
                                this.website = this.draft.website
                                this.avatarPreview = this.draft.avatarPreview
                                this.saving = false
                                this.editMode = false
                                this.savedToast = true
                                setTimeout(() => this.savedToast = false, 2500)
                            }, 800)
                        }
                    }">

                        <!-- Header / cover -->
                        <div class="fade-up bg-white rounded-2xl border border-slate-200 overflow-hidden mb-6">
                            <div class="h-28 sm:h-36 bg-gradient-to-r from-blue-500 to-blue-700"></div>
                            <div class="px-5 sm:px-8 pb-6">
                                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-12">
                                    <div class="flex items-end gap-4">
                                        <div class="relative shrink-0">
                                            <div
                                                class="w-24 h-24 rounded-2xl ring-4 ring-white bg-slate-100 overflow-hidden flex items-center justify-center text-slate-400">
                                                <template x-if="avatarSrc()">
                                                    <img :src="avatarSrc()" class="w-full h-full object-cover">
                                                </template>
                                                <template x-if="!avatarSrc()">
                                                    <i class="fa-solid fa-user text-3xl"></i>
                                                </template>
                                            </div>
                                            <label x-show="editMode" x-transition.scale.duration.150ms
                                                class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center cursor-pointer hover:bg-blue-500 transition shadow ring-2 ring-white"
                                                title="Ganti foto">
                                                <i class="fa-solid fa-camera text-xs"></i>
                                                <input type="file" accept="image/*" class="hidden"
                                                    @change="onAvatarChange">
                                            </label>
                                        </div>
                                        <div class="pb-1">
                                            <h2 class="font-Open-Sans text-lg font-bold text-slate-900" x-text="name">
                                            </h2>
                                            <p class="text-sm text-slate-500" x-text="email"></p>
                                        </div>
                                    </div>
                                    <span
                                        class="font-Roboto text-[11px] font-semibold bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full w-fit inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-badge-check text-[11px]"></i>
                                        Penulis Terverifikasi</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                            <!-- Left column -->
                            <div class="xl:col-span-1 space-y-4">

                                <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5">
                                    <h3 class="font-Open-Sans font-bold text-slate-900 mb-4">Ringkasan Akun</h3>
                                    <ul class="space-y-3 text-sm">
                                        <li class="flex items-center justify-between">
                                            <span class="text-slate-500">Total artikel</span>
                                            <span class="font-Roboto font-semibold text-slate-900">248</span>
                                        </li>
                                        <li class="flex items-center justify-between">
                                            <span class="text-slate-500">Total dilihat</span>
                                            <span class="font-Roboto font-semibold text-slate-900">128,4K</span>
                                        </li>
                                        <li class="flex items-center justify-between">
                                            <span class="text-slate-500">Bergabung sejak</span>
                                            <span class="font-Roboto font-semibold text-slate-900">Jan 2024</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5">
                                    <h3 class="font-Open-Sans font-bold text-slate-900 mb-1">Keamanan</h3>
                                    <p class="text-xs text-slate-500 mb-4">Kelola password dan akses akun Anda.</p>
                                    <button
                                        class="w-full flex items-center justify-center gap-2 h-10 rounded-lg border border-slate-200 font-Open-Sans text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                                        <i class="fa-solid fa-key text-sm"></i> Ganti Password
                                    </button>
                                </div>
                            </div>

                            <!-- Right column: profile detail / edit -->
                            <div class="xl:col-span-2">
                                <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">

                                    <div class="flex items-start justify-between gap-4 mb-5">
                                        <div>
                                            <h3 class="font-Open-Sans font-bold text-slate-900"
                                                x-text="editMode ? 'Edit Profil' : 'Profil'"></h3>
                                            <p class="text-xs text-slate-500 mt-1"
                                                x-text="editMode ? 'Ubah data di bawah, lalu simpan untuk memperbarui.' : 'Informasi ini akan tampil di halaman publik artikel Anda.'">
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-3 shrink-0">
                                            <span x-show="savedToast" x-transition
                                                class="inline-flex items-center gap-1.5 text-xs font-Open-Sans font-medium text-emerald-600">
                                                <i class="fa-solid fa-circle-check text-xs"></i> Tersimpan
                                            </span>
                                            <button type="button" x-show="!editMode" @click="startEdit"
                                                class="h-9 px-4 rounded-lg border border-slate-200 font-Open-Sans text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-300 transition flex items-center gap-2">
                                                <i class="fa-solid fa-pen text-[11px]"></i> Edit Profil
                                            </button>
                                        </div>
                                    </div>

                                    <!-- VIEW MODE: read-only, tidak ada field yang bisa diubah di sini -->
                                    <dl x-show="!editMode" x-transition.opacity.duration.150ms
                                        class="divide-y divide-slate-100">
                                        <div class="py-3 first:pt-0">
                                            <dt
                                                class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                                <i class="fa-solid fa-user w-3.5 text-slate-400"></i> Nama Lengkap
                                            </dt>
                                            <dd class="font-Open-Sans text-sm text-slate-900" x-text="name"></dd>
                                        </div>
                                        <div class="py-3">
                                            <dt
                                                class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                                <i class="fa-solid fa-envelope w-3.5 text-slate-400"></i> Email
                                            </dt>
                                            <dd class="font-Open-Sans text-sm text-slate-900" x-text="email"></dd>
                                        </div>
                                        <div class="py-3">
                                            <dt
                                                class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                                <i class="fa-solid fa-globe w-3.5 text-slate-400"></i> Website
                                            </dt>
                                            <dd class="font-Open-Sans text-sm">
                                                <a :href="website" target="_blank" rel="noopener"
                                                    class="text-blue-600 hover:underline break-all" x-text="website"></a>
                                            </dd>
                                        </div>
                                        <div class="py-3 last:pb-0">
                                            <dt
                                                class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                                <i class="fa-solid fa-align-left w-3.5 text-slate-400"></i> Bio
                                            </dt>
                                            <dd class="font-Open-Sans text-sm text-slate-700 leading-relaxed whitespace-pre-line"
                                                x-text="bio"></dd>
                                        </div>
                                    </dl>

                                    <!-- EDIT MODE: input baru muncul setelah tombol "Edit Profil" diklik -->
                                    <form x-show="editMode" x-transition.opacity.duration.150ms
                                        @submit.prevent="saveProfile" class="space-y-4">
                                        <div>
                                            <label class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Nama
                                                Lengkap</label>
                                            <input type="text" x-model="draft.name"
                                                class="w-full h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        </div>
                                        <div>
                                            <label
                                                class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Email</label>
                                            <input type="email" x-model="draft.email"
                                                class="w-full h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        </div>
                                        <div>
                                            <label
                                                class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Website</label>
                                            <input type="url" x-model="draft.website"
                                                class="w-full h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        </div>
                                        <div>
                                            <label
                                                class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Bio</label>
                                            <textarea x-model="draft.bio" rows="4" maxlength="200"
                                                class="w-full px-3 py-2.5 rounded-lg border border-slate-200 font-Open-Sans text-sm resize-none focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"></textarea>
                                            <p class="text-[11px] text-slate-400 mt-1 text-right"><span
                                                    x-text="(draft.bio || '').length"></span>/200</p>
                                        </div>

                                        <div class="flex items-center gap-3 pt-2">
                                            <button type="submit" :disabled="saving"
                                                class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-500 disabled:opacity-60 disabled:cursor-not-allowed text-white font-Open-Sans text-sm font-semibold transition flex items-center gap-2">
                                                <i class="fa-solid fa-circle-notch fa-spin text-sm" x-show="saving"></i>
                                                <span x-text="saving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                                            </button>
                                            <button type="button" :disabled="saving" @click="cancelEdit"
                                                class="h-10 px-5 rounded-lg border border-slate-200 disabled:opacity-60 disabled:cursor-not-allowed text-slate-600 font-Open-Sans text-sm font-semibold hover:bg-slate-50 transition">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
</x-dashboard>
