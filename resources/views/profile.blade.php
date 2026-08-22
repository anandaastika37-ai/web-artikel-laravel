<x-Dashboard-Layout>

    <div x-data="{
                        name: @js($user->fullname),
                        username: @js($user->username),
                        email: @js($user->email),
                        bio: @js($user->bio ?? ''),
                        website: @js($user->website ?? ''),
                        avatarUrl: @js($user->avatar_url),
                        editMode: false,
                        saving: false,
                        savedToast: false,
                        errors: {},
                        draft: {},
                        avatarSrc() {
                            return this.editMode ? (this.draft.avatarPreview || this.avatarUrl) : this.avatarUrl
                        },
                        startEdit() {
                            this.errors = {}
                            this.draft = {
                                name: this.name,
                                username: this.username,
                                email: this.email,
                                bio: this.bio,
                                website: this.website,
                                avatarPreview: null,
                                avatarFile: null,
                            }
                            this.editMode = true
                        },
                        cancelEdit() {
                            this.editMode = false
                            this.errors = {}
                        },
                        onAvatarChange(e) {
                            const file = e.target.files[0]
                            if (!file) return
                            this.draft.avatarFile = file
                            const reader = new FileReader()
                            reader.onload = () => { this.draft.avatarPreview = reader.result }
                            reader.readAsDataURL(file)
                        },
                        fieldError(field) {
                            return this.errors[field] ? this.errors[field][0] : null
                        },
                        async saveProfile() {
                            this.saving = true
                            this.errors = {}

                            const formData = new FormData()
                            formData.append('fullname', this.draft.name ?? '')
                            formData.append('username', this.draft.username ?? '')
                            formData.append('email', this.draft.email ?? '')
                            formData.append('website', this.draft.website ?? '')
                            formData.append('bio', this.draft.bio ?? '')
                            if (this.draft.avatarFile) {
                                formData.append('avatar', this.draft.avatarFile)
                            }

                            try {
                                const res = await fetch('{{ route('dashboard.profile.update') }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                        'Accept': 'application/json',
                                    },
                                    body: formData,
                                })

                                const data = await res.json()

                                if (res.status === 422) {
                                    this.errors = data.errors || {}
                                    this.saving = false
                                    return
                                }

                                if (!res.ok) throw new Error(data.message || 'Gagal menyimpan')

                                this.name = data.user.fullname
                                this.username = data.user.username
                                this.email = data.user.email
                                this.bio = data.user.bio
                                this.website = data.user.website
                                this.avatarUrl = data.user.avatar_url
                                this.saving = false
                                this.editMode = false
                                this.savedToast = true
                                setTimeout(() => this.savedToast = false, 2500)
                            } catch (err) {
                                this.saving = false
                                alert('Terjadi kesalahan saat menyimpan profil. Coba lagi.')
                            }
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
                                            <h2 class="font-Open-Sans text-lg font-bold text-slate-900" x-text="username">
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
                                            <span class="font-Roboto font-semibold text-slate-900">{{ number_format($totalArtikel) }}</span>
                                        </li>
                                        <li class="flex items-center justify-between">
                                            <span class="text-slate-500">Total dilihat</span>
                                            <span class="font-Roboto font-semibold text-slate-900">{{ number_format($totalDilihat) }}</span>
                                        </li>
                                        <li class="flex items-center justify-between">
                                            <span class="text-slate-500">Bergabung sejak</span>
                                            <span class="font-Roboto font-semibold text-slate-900">{{ $user->created_at->translatedFormat('M Y') }}</span>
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

                                    <!-- VIEW MODE: read-only -->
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
                                                <template x-if="website">
                                                    <a :href="website" target="_blank" rel="noopener"
                                                        class="text-blue-600 hover:underline break-all" x-text="website"></a>
                                                </template>
                                                <template x-if="!website">
                                                    <span class="text-slate-400">Belum diisi</span>
                                                </template>
                                            </dd>
                                        </div>
                                        <div class="py-3 last:pb-0">
                                            <dt
                                                class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                                <i class="fa-solid fa-align-left w-3.5 text-slate-400"></i> Bio
                                            </dt>
                                            <dd class="font-Open-Sans text-sm text-slate-700 leading-relaxed whitespace-pre-line"
                                                x-text="bio || 'Belum diisi'"></dd>
                                        </div>
                                    </dl>

                                    <!-- EDIT MODE: input muncul setelah tombol "Edit Profil" diklik -->
                                    <form x-show="editMode" x-transition.opacity.duration.150ms
                                        @submit.prevent="saveProfile" method="POST"
                                        action="{{ route('dashboard.profile.update') }}" enctype="multipart/form-data"
                                        class="space-y-4">
                                        @csrf
                                        <div>
                                            <label class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Nama
                                                Lengkap</label>
                                            <input type="text" name="fullname" x-model="draft.name"
                                                class="w-full h-10 px-3 rounded-lg border font-Open-Sans text-sm focus:outline-none focus:ring-2 transition"
                                                :class="fieldError('fullname') ? 'border-red-400 focus:ring-red-300 focus:border-red-400' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500'">
                                            <p x-show="fieldError('fullname')" x-text="fieldError('fullname')"
                                                class="text-xs text-red-500 mt-1"></p>
                                        </div>
                                        <div>
                                            <label
                                                class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Email</label>
                                            <input type="email" name="email" x-model="draft.email"
                                                class="w-full h-10 px-3 rounded-lg border font-Open-Sans text-sm focus:outline-none focus:ring-2 transition"
                                                :class="fieldError('email') ? 'border-red-400 focus:ring-red-300 focus:border-red-400' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500'">
                                            <p x-show="fieldError('email')" x-text="fieldError('email')"
                                                class="text-xs text-red-500 mt-1"></p>
                                        </div>
                                        <div>
                                            <label
                                                class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Website</label>
                                            <input type="url" name="website" x-model="draft.website"
                                                placeholder="https://"
                                                class="w-full h-10 px-3 rounded-lg border font-Open-Sans text-sm focus:outline-none focus:ring-2 transition"
                                                :class="fieldError('website') ? 'border-red-400 focus:ring-red-300 focus:border-red-400' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500'">
                                            <p x-show="fieldError('website')" x-text="fieldError('website')"
                                                class="text-xs text-red-500 mt-1"></p>
                                        </div>
                                        <div>
                                            <label
                                                class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Bio</label>
                                            <textarea name="bio" x-model="draft.bio" rows="4" maxlength="200"
                                                class="w-full px-3 py-2.5 rounded-lg border font-Open-Sans text-sm resize-none focus:outline-none focus:ring-2 transition"
                                                :class="fieldError('bio') ? 'border-red-400 focus:ring-red-300 focus:border-red-400' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500'"></textarea>
                                            <div class="flex items-center justify-between mt-1">
                                                <p x-show="fieldError('bio')" x-text="fieldError('bio')"
                                                    class="text-xs text-red-500"></p>
                                                <p class="text-[11px] text-slate-400 ml-auto"><span
                                                        x-text="(draft.bio || '').length"></span>/200</p>
                                            </div>
                                        </div>
                                        <p x-show="fieldError('avatar')" x-text="fieldError('avatar')"
                                            class="text-xs text-red-500"></p>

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
</x-Dashboard-Layout>
