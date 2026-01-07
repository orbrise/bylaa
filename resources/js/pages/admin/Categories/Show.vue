<template>
  <AdminLayout>
    <Head :title="`${category.name} - Categories`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.categories.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Categories
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ category.name }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ category.name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage subcategories for this category
          </p>
        </div>
        <button 
          @click="showAddModal = true"
          class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
        >
          Add Subcategory
        </button>
      </div>

      <!-- Category Info Card -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-4">
            <div v-if="category.thumb_image" class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
              <img :src="getImageUrl(category.thumb_image)" :alt="category.name" class="w-full h-full object-cover" />
            </div>
            <div v-else class="w-16 h-16 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
              <span class="text-xs text-gray-400">No image</span>
            </div>
            <div v-if="category.icon" class="w-12 h-12 flex items-center justify-center">
              <img v-if="isImageUrl(category.icon)" :src="category.icon" :alt="category.name" class="w-full h-full object-contain" />
              <div v-else v-html="category.icon"></div>
            </div>
            <div v-else class="w-12 h-12 rounded bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
              <span class="text-xs text-gray-400">No icon</span>
            </div>
          </div>
          <button 
            @click="showEditCategoryModal = true"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Category
          </button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Slug</label>
            <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.slug }}</p>
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
            <p class="mt-1">
              <span :class="category.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                {{ category.is_active ? 'Active' : 'Inactive' }}
              </span>
            </p>
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Subcategories</label>
            <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subcategories.length }}</p>
          </div>
        </div>
        <div v-if="category.description" class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-800">
          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</label>
          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.description }}</p>
        </div>
      </div>

      <!-- Subcategories Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">Subcategories</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Thumb</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Icon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sort Order</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="subcategory in subcategories" :key="subcategory.id" class="hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="subcategory.thumb_image" class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img :src="getImageUrl(subcategory.thumb_image)" :alt="subcategory.name" class="w-full h-full object-cover" />
                  </div>
                  <div v-else class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">No image</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="subcategory.icon" class="w-8 h-8 flex items-center justify-center">
                    <img v-if="isImageUrl(subcategory.icon)" :src="subcategory.icon" :alt="subcategory.name" class="w-full h-full object-contain" />
                    <div v-else v-html="subcategory.icon"></div>
                  </div>
                  <div v-else class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">—</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ subcategory.name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ subcategory.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="subcategory.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ subcategory.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ subcategory.sort_order || 0 }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(subcategory.created_at) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <button 
                    @click="editSubcategory(subcategory)"
                    class="text-brand-500 hover:text-brand-600 dark:text-brand-400 mr-4"
                  >
                    Edit
                  </button>
                  <button 
                    @click="deleteSubcategory(subcategory)"
                    class="text-red-500 hover:text-red-600"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="subcategories.length === 0">
                <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No subcategories found. Click "Add Subcategory" to create one.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Edit Category Modal -->
    <div 
      v-if="showEditCategoryModal"
      class="fixed inset-0 z-50 flex items-start justify-center p-4 overflow-y-auto"
      @click.self="closeCategoryModal"
    >
      <!-- Backdrop -->
      <div class="fixed inset-0 bg-black/50 dark:bg-black/70" @click="closeCategoryModal"></div>
      
      <!-- Modal Content -->
      <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl dark:bg-gray-800 mt-8 mb-8">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700 sticky top-0 bg-white dark:bg-gray-800 z-10">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            Edit Category
          </h3>
          <button 
            @click="closeCategoryModal" 
            class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Form -->
        <div class="p-6 max-h-[calc(100vh-12rem)] overflow-y-auto">
          <form @submit.prevent="saveCategory" class="space-y-4">
            <!-- Name -->
            <div>
              <label for="category_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Name *
              </label>
              <input
                id="category_name"
                v-model="categoryForm.name"
                type="text"
                required
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Enter category name"
              />
            </div>

            <!-- Slug -->
            <div>
              <label for="category_slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Slug *
              </label>
              <input
                id="category_slug"
                v-model="categoryForm.slug"
                type="text"
                required
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="category-slug"
              />
            </div>

            <!-- Description -->
            <div>
              <label for="category_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Description
              </label>
              <textarea
                id="category_description"
                v-model="categoryForm.description"
                rows="3"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Optional description"
              />
            </div>

            <!-- Icon -->
            <div>
              <label for="category_icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Icon (SVG code or SVG file)
              </label>
              <div class="mb-2">
                <input
                  id="category_icon_file"
                  type="file"
                  accept=".svg,image/svg+xml"
                  @change="handleCategoryIconFileChange"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Or paste SVG code below:</p>
              </div>
              <textarea
                id="category_icon"
                v-model="categoryForm.icon"
                rows="3"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400 font-mono text-xs"
                placeholder="Paste SVG code here"
              />
              <div v-if="categoryForm.icon" class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Preview:</label>
                <div class="w-12 h-12 flex items-center justify-center border border-gray-200 dark:border-gray-600 rounded" v-html="categoryForm.icon"></div>
              </div>
            </div>

            <!-- Thumb Image -->
            <div>
              <label for="category_thumb_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Thumbnail Image
              </label>
              <input
                id="category_thumb_image"
                type="file"
                accept="image/*"
                @change="handleCategoryThumbImageChange"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              />
              <p v-if="categoryForm.thumb_image_preview" class="mt-2">
                <img :src="categoryForm.thumb_image_preview" alt="Preview" class="w-24 h-24 rounded-lg object-cover border border-gray-200 dark:border-gray-600" />
              </p>
              <p v-else-if="categoryForm.thumb_image_url" class="mt-2">
                <img :src="getImageUrl(categoryForm.thumb_image_url)" alt="Current" class="w-24 h-24 rounded-lg object-cover border border-gray-200 dark:border-gray-600" />
              </p>
            </div>

            <!-- Sort Order & Active -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="category_sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                  Sort Order
                </label>
                <input
                  id="category_sort_order"
                  v-model.number="categoryForm.sort_order"
                  type="number"
                  min="0"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                  placeholder="0"
                />
              </div>
              <div class="flex items-end">
                <label class="flex items-center cursor-pointer">
                  <input
                    id="category_is_active"
                    v-model="categoryForm.is_active"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                  <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                </label>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
              <button
                type="button"
                @click="closeCategoryModal"
                :disabled="categoryForm.processing"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="categoryForm.processing"
                class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
              >
                <span v-if="categoryForm.processing" class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Updating...
                </span>
                <span v-else>Update</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Add/Edit Subcategory Modal -->
    <div 
      v-if="showAddModal"
      class="fixed inset-0 z-50 flex items-start justify-center p-4 overflow-y-auto"
      @click.self="closeModal"
    >
      <!-- Backdrop -->
      <div class="fixed inset-0 bg-black/50 dark:bg-black/70" @click="closeModal"></div>
      
      <!-- Modal Content -->
      <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl dark:bg-gray-800 mt-8 mb-8">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700 sticky top-0 bg-white dark:bg-gray-800 z-10">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
            {{ editingSubcategory ? 'Edit Subcategory' : 'Add Subcategory' }}
          </h3>
          <button 
            @click="closeModal" 
            class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Form -->
        <div class="p-6 max-h-[calc(100vh-12rem)] overflow-y-auto">

          <form @submit.prevent="saveSubcategory" class="space-y-4">
            <!-- Name -->
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Name *
              </label>
              <input
                id="name"
                v-model="form.name"
                @input="generateSlug"
                type="text"
                required
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Enter subcategory name"
              />
              <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.name }}
              </p>
            </div>

            <!-- Slug -->
            <div>
              <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Slug *
              </label>
              <input
                id="slug"
                v-model="form.slug"
                type="text"
                required
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="subcategory-slug"
              />
              <p v-if="form.errors.slug" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.slug }}
              </p>
            </div>

            <!-- Description -->
            <div>
              <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Description
              </label>
              <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="Optional description"
              />
            </div>

            <!-- Icon (SVG code or SVG image) -->
            <div>
              <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Icon (SVG code or SVG file)
              </label>
              <div class="mb-2">
                <input
                  id="icon_file"
                  type="file"
                  accept=".svg,image/svg+xml"
                  @change="handleIconFileChange"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Or paste SVG code below:</p>
              </div>
              <textarea
                id="icon"
                v-model="form.icon"
                rows="3"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400 font-mono text-xs"
                placeholder="Paste SVG code here"
              />
              <div v-if="form.icon" class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <label class="text-xs text-gray-500 dark:text-gray-400 mb-1 block">Preview:</label>
                <div class="w-12 h-12 flex items-center justify-center border border-gray-200 dark:border-gray-600 rounded" v-html="form.icon"></div>
              </div>
            </div>

            <!-- Thumb Image -->
            <div>
              <label for="thumb_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                Thumbnail Image
              </label>
              <input
                id="thumb_image"
                type="file"
                accept="image/*"
                @change="handleThumbImageChange"
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              />
              <p v-if="form.thumb_image_preview" class="mt-2">
                <img :src="form.thumb_image_preview" alt="Preview" class="w-24 h-24 rounded-lg object-cover border border-gray-200 dark:border-gray-600" />
              </p>
              <p v-else-if="form.thumb_image_url" class="mt-2">
                <img :src="getImageUrl(form.thumb_image_url)" alt="Current" class="w-24 h-24 rounded-lg object-cover border border-gray-200 dark:border-gray-600" />
              </p>
            </div>

            <!-- Sort Order & Active -->
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label for="sort_order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                  Sort Order
                </label>
                <input
                  id="sort_order"
                  v-model.number="form.sort_order"
                  type="number"
                  min="0"
                  class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                  placeholder="0"
                />
              </div>
              <div class="flex items-end">
                <label class="flex items-center cursor-pointer">
                  <input
                    id="is_active"
                    v-model="form.is_active"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                  <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Active</span>
                </label>
              </div>
            </div>

            <!-- Error Messages -->
            <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-3 dark:bg-red-900/20 dark:border-red-800">
              <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-1">Please fix the errors:</p>
              <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
                <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
              </ul>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
              <button
                type="button"
                @click="closeModal"
                :disabled="form.processing"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="form.processing"
                class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
              >
                <span v-if="form.processing" class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ editingSubcategory ? 'Updating...' : 'Creating...' }}
                </span>
                <span v-else>{{ editingSubcategory ? 'Update' : 'Create' }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Subcategory {
  id: number
  name: string
  slug: string
  is_active: boolean
  sort_order: number
  created_at: string
  thumb_image?: string
  icon?: string
  description?: string
}

interface Category {
  id: number
  name: string
  slug: string
  description?: string
  is_active: boolean
  thumb_image?: string
  icon?: string
  sort_order?: number
}

interface Props {
  category: Category
  subcategories: Subcategory[]
}

const props = defineProps<Props>()

const showAddModal = ref(false)
const showEditCategoryModal = ref(false)
const editingSubcategory = ref<Subcategory | null>(null)

const form = useForm({
  name: '',
  slug: '',
  description: '',
  sort_order: 0,
  is_active: true,
  icon: '',
  icon_file: null as File | null,
  thumb_image: null as File | null,
  thumb_image_preview: '',
  thumb_image_url: '',
})

const categoryForm = useForm({
  name: props.category.name,
  slug: props.category.slug,
  description: props.category.description || '',
  sort_order: props.category.sort_order || 0,
  is_active: props.category.is_active,
  icon: props.category.icon || '',
  icon_file: null as File | null,
  thumb_image: null as File | null,
  thumb_image_preview: '',
  thumb_image_url: props.category.thumb_image || '',
})

// Generate slug from name
const generateSlug = () => {
  if (!editingSubcategory.value && form.name) {
    form.slug = form.name
      .toLowerCase()
      .trim()
      .replace(/[^\w\s-]/g, '') // Remove special characters
      .replace(/[\s_-]+/g, '-') // Replace spaces and underscores with hyphens
      .replace(/^-+|-+$/g, '') // Remove leading/trailing hyphens
  }
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const getImageUrl = (path: string) => {
  if (!path) return ''
  // If path starts with http, return as is
  if (path.startsWith('http')) return path
  // Otherwise, prepend storage URL
  return `/storage/${path}`
}

const isImageUrl = (icon: string) => {
  if (!icon) return false
  // Check if it's an image URL or starts with /storage/
  return icon.startsWith('http') || icon.startsWith('/storage/') || icon.startsWith('/')
}

const handleThumbImageChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    form.thumb_image = target.files[0]
    form.thumb_image_preview = URL.createObjectURL(target.files[0])
  }
}

const handleCategoryThumbImageChange = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    categoryForm.thumb_image = target.files[0]
    categoryForm.thumb_image_preview = URL.createObjectURL(target.files[0])
  }
}

const handleIconFileChange = async (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    form.icon_file = target.files[0]
    // Read SVG file content
    const reader = new FileReader()
    reader.onload = (e) => {
      form.icon = e.target?.result as string
    }
    reader.readAsText(target.files[0])
  }
}

const handleCategoryIconFileChange = async (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    categoryForm.icon_file = target.files[0]
    // Read SVG file content
    const reader = new FileReader()
    reader.onload = (e) => {
      categoryForm.icon = e.target?.result as string
    }
    reader.readAsText(target.files[0])
  }
}

const editSubcategory = (subcategory: Subcategory) => {
  editingSubcategory.value = subcategory
  form.name = subcategory.name
  form.slug = subcategory.slug
  form.description = subcategory.description || ''
  form.sort_order = subcategory.sort_order || 0
  form.is_active = subcategory.is_active
  form.icon = subcategory.icon || ''
  form.thumb_image = null
  form.thumb_image_preview = ''
  form.thumb_image_url = subcategory.thumb_image || ''
  showAddModal.value = true
}

const deleteSubcategory = (subcategory: Subcategory) => {
  if (confirm('Are you sure you want to delete this subcategory?')) {
    router.delete(route('admin.categories.subcategories.destroy', { 
      category: props.category.id, 
      subcategory: subcategory.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        // Reload the page to refresh subcategories list
        router.reload()
      },
    })
  }
}

const saveSubcategory = () => {
  const formData = new FormData()
  formData.append('name', form.name)
  formData.append('slug', form.slug)
  formData.append('description', form.description || '')
  formData.append('sort_order', String(form.sort_order || 0))
  formData.append('is_active', form.is_active ? '1' : '0')
  
  // Handle icon - either file or code
  if (form.icon_file) {
    formData.append('icon_file', form.icon_file)
  } else if (form.icon) {
    formData.append('icon', form.icon)
  }
  
  if (form.thumb_image) {
    formData.append('thumb_image', form.thumb_image)
  }

  if (editingSubcategory.value) {
    // Update existing subcategory
    formData.append('_method', 'PUT')
    router.post(route('admin.categories.subcategories.update', { 
      category: props.category.id, 
      subcategory: editingSubcategory.value.id 
    }), formData, {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        router.reload()
      },
    })
  } else {
    // Create new subcategory
    router.post(route('admin.categories.subcategories.store', { category: props.category.id }), formData, {
      preserveScroll: true,
      onSuccess: () => {
        closeModal()
        router.reload()
      },
    })
  }
}

const saveCategory = () => {
  const formData = new FormData()
  formData.append('name', categoryForm.name)
  formData.append('slug', categoryForm.slug)
  formData.append('description', categoryForm.description || '')
  formData.append('sort_order', String(categoryForm.sort_order || 0))
  formData.append('is_active', categoryForm.is_active ? '1' : '0')
  
  // Handle icon - either file or code
  if (categoryForm.icon_file) {
    formData.append('icon_file', categoryForm.icon_file)
  } else if (categoryForm.icon) {
    formData.append('icon', categoryForm.icon)
  }
  
  if (categoryForm.thumb_image) {
    formData.append('thumb_image', categoryForm.thumb_image)
  }

  formData.append('_method', 'PUT')
  router.post(route('admin.categories.update', { category: props.category.id }), formData, {
    preserveScroll: true,
    onSuccess: () => {
      closeCategoryModal()
      router.reload()
    },
  })
}

const closeModal = () => {
  showAddModal.value = false
  editingSubcategory.value = null
  form.reset()
  form.clearErrors()
  form.thumb_image = null
  form.thumb_image_preview = ''
  form.thumb_image_url = ''
  form.icon_file = null
}

const closeCategoryModal = () => {
  showEditCategoryModal.value = false
  categoryForm.name = props.category.name
  categoryForm.slug = props.category.slug
  categoryForm.description = props.category.description || ''
  categoryForm.sort_order = props.category.sort_order || 0
  categoryForm.is_active = props.category.is_active
  categoryForm.icon = props.category.icon || ''
  categoryForm.icon_file = null
  categoryForm.thumb_image = null
  categoryForm.thumb_image_preview = ''
  categoryForm.thumb_image_url = props.category.thumb_image || ''
  categoryForm.clearErrors()
}
</script>

