<template>
  <aside
    :class="[
      'fixed mt-16 flex flex-col lg:mt-0 top-0 px-3 left-0 bg-white text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-100 shadow-[0_4px_28px_rgba(16,24,40,0.05)]',
      {
        'lg:w-[290px]': isExpanded || isMobileOpen || isHovered,
        'lg:w-[70px]': !isExpanded && !isHovered,
        'translate-x-0 w-[290px]': isMobileOpen,
        '-translate-x-full': !isMobileOpen,
        'lg:translate-x-0': true,
      },
    ]"
    @mouseenter="!isExpanded && (isHovered = true)"
    @mouseleave="isHovered = false"
  >
    <div
      :class="[
        'pb-4 pt-5 mb-1 px-1 flex shrink-0 justify-start border-b border-gray-100',
      ]"
    >
      <Link :href="route('admin.dashboard')">
        <img
          v-if="isExpanded || isHovered || isMobileOpen"
          class="dark:hidden"
          :src="asset('assets/web/images/logo/logo.svg')"
          alt="Logo"
          width="120"
          height="40"
        />
        <img
          v-if="isExpanded || isHovered || isMobileOpen"
          class="hidden dark:block"
          :src="asset('assets/web/images/logo/logo.svg')"
          alt="Logo"
          width="120"
          height="40"
        />
        <img
          v-else
          :src="asset('assets/web/images/logo/fav_icon.png')"
          alt="Logo"
          width="32"
          height="32"
        />
      </Link>
    </div>
    <div
      class="flex flex-col flex-1 overflow-y-auto duration-300 ease-linear no-scrollbar min-h-0 pt-2"
    >
      <nav class="mb-5 px-1">
        <div class="flex flex-col gap-4">
          <div v-for="(menuGroup, groupIndex) in menuGroups" :key="groupIndex">
            <h2
              :class="[
                'mb-2.5 px-2 text-[11px] font-semibold uppercase tracking-[0.08em] flex leading-[16px] text-gray-400',
                !isExpanded && !isHovered
                  ? 'lg:justify-center'
                  : 'justify-start',
              ]"
            >
              <template v-if="isExpanded || isHovered || isMobileOpen">
                {{ menuGroup.title }}
              </template>
              <HorizontalDots v-else />
            </h2>
            <ul class="flex flex-col gap-1.5">
              <li v-for="(item, index) in menuGroup.items" :key="item.name">
                <button
                  v-if="item.subItems"
                  @click="toggleSubmenu(groupIndex, index)"
                  :class="[
                    'menu-item group w-full flex items-center gap-2.5 text-black-light h-9 px-2.5 transition-colors duration-200',
                    {
                      'menu-item-active': isSubmenuOpen(groupIndex, index),
                      'menu-item-inactive': !isSubmenuOpen(groupIndex, index),
                    },
                    !isExpanded && !isHovered
                      ? 'lg:justify-center lg:px-0'
                      : 'lg:justify-start',
                  ]"
                >
                  <span
                    :class="[
                      'flex items-center justify-center w-5 h-5 shrink-0',
                      isSubmenuOpen(groupIndex, index)
                        ? 'menu-item-icon-active'
                        : 'menu-item-icon-inactive',
                    ]"
                  >
                    <component :is="item.icon" />
                  </span>
                  <span
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="menu-item-text truncate font-medium"
                    >{{ item.name }}</span
                  >
                  <ChevronDownIcon
                    v-if="isExpanded || isHovered || isMobileOpen"
                    :class="[
                      'ml-auto w-4 h-4 transition-transform duration-200',
                      {
                        'rotate-180 text-brand-500': isSubmenuOpen(
                          groupIndex,
                          index
                        ),
                      },
                    ]"
                  />
                </button>
                <Link
                  v-else-if="item.route"
                  :href="route(item.route)"
                  :class="[
                    'menu-item group flex items-center gap-2.5 text-black-light h-9 px-2.5 transition-colors duration-200',
                    {
                      'menu-item-active': isActive(item.route),
                      'menu-item-inactive': !isActive(item.route),
                    },
                    !isExpanded && !isHovered
                      ? 'lg:justify-center lg:px-0'
                      : 'lg:justify-start',
                  ]"
                >
                  <span
                    :class="[
                      'flex items-center justify-center w-5 h-5 shrink-0',
                      isActive(item.route)
                        ? 'menu-item-icon-active'
                        : 'menu-item-icon-inactive',
                    ]"
                  >
                    <component :is="item.icon" />
                  </span>
                  <span
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="menu-item-text truncate font-medium"
                    >{{ item.name }}</span
                  >
                </Link>
                <transition
                  @enter="startTransition"
                  @after-enter="endTransition"
                  @before-leave="startTransition"
                  @after-leave="endTransition"
                >
                  <div
                    v-show="
                      isSubmenuOpen(groupIndex, index) &&
                      (isExpanded || isHovered || isMobileOpen)
                    "
                  >
                    <ul class="mt-1.5 space-y-1 ml-5 pl-3 border-l border-gray-200/90">
                      <template v-for="subItem in item.subItems" :key="subItem.name">
                        <template v-if="subItem.subItems">
                          <li class="mt-2">
                            <button
                              type="button"
                              @click="toggleNestedSubmenu(getNestedSubmenuKey(groupIndex, index, subItem.name))"
                              class="menu-dropdown-item w-full flex items-center gap-1.5 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-[0.08em] hover:text-gray-700 cursor-pointer py-1"
                            >
                              {{ subItem.name }}
                              <ChevronDownIcon
                                :class="[
                                  'ml-auto w-4 h-4 transition-transform duration-200',
                                  {
                                    'rotate-180': isNestedSubmenuOpen(groupIndex, index, subItem),
                                  },
                                ]"
                              />
                            </button>
                          </li>
                          <li>
                            <transition
                              enter-active-class="transition-all duration-200 ease-out"
                              enter-from-class="opacity-0 max-h-0 overflow-hidden"
                              enter-to-class="opacity-100 max-h-[500px]"
                              leave-active-class="transition-all duration-200 ease-in"
                              leave-from-class="opacity-100 max-h-[500px]"
                              leave-to-class="opacity-0 max-h-0 overflow-hidden"
                            >
                              <ul v-if="isNestedSubmenuOpen(groupIndex, index, subItem)" class="ml-3 mt-1 space-y-1">
                                <li v-for="nested in subItem.subItems" :key="nested.name">
                            <Link
                              :href="getSubItemHref(nested)"
                              :class="[
                                'menu-dropdown-item',
                                {
                                  'menu-dropdown-item-active': isActive(
                                    nested.route,
                                    nested.path
                                  ),
                                  'menu-dropdown-item-inactive': !isActive(
                                    nested.route,
                                    nested.path
                                  ),
                                },
                                !isExpanded && !isHovered
                                  ? 'lg:justify-center'
                                  : 'lg:justify-start',
                              ]"
                            >
                              {{ nested.name }}
                              <span class="flex items-center gap-1 ml-auto">
                                <span v-if="nested.new" class="menu-dropdown-badge" :class="isActive(nested.route, nested.path) ? 'menu-dropdown-badge-active' : 'menu-dropdown-badge-inactive'">new</span>
                                <span v-if="nested.pro" class="menu-dropdown-badge" :class="isActive(nested.route, nested.path) ? 'menu-dropdown-badge-active' : 'menu-dropdown-badge-inactive'">pro</span>
                              </span>
                            </Link>
                                </li>
                              </ul>
                            </transition>
                          </li>
                        </template>
                        <li v-else>
                          <Link
                            :href="getSubItemHref(subItem)"
                            :class="[
                              'menu-dropdown-item',
                              {
                                'menu-dropdown-item-active': isActive(
                                  subItem.route,
                                  subItem.path
                                ),
                                'menu-dropdown-item-inactive': !isActive(
                                  subItem.route,
                                  subItem.path
                                ),
                              },
                              !isExpanded && !isHovered
                                ? 'lg:justify-center'
                                : 'lg:justify-start',
                            ]"
                          >
                            {{ subItem.name }}
                          <span class="flex items-center gap-1 ml-auto">
                            <span
                              v-if="subItem.new"
                              :class="[
                                'menu-dropdown-badge',
                                {
                                  'menu-dropdown-badge-active': isActive(
                                    subItem.route
                                  ),
                                  'menu-dropdown-badge-inactive': !isActive(
                                    subItem.route
                                  ),
                                },
                              ]"
                            >
                              new
                            </span>
                            <span
                              v-if="subItem.pro"
                              :class="[
                                'menu-dropdown-badge',
                                {
                                  'menu-dropdown-badge-active': isActive(
                                    subItem.route
                                  ),
                                  'menu-dropdown-badge-inactive': !isActive(
                                    subItem.route
                                  ),
                                },
                              ]"
                            >
                              pro
                            </span>
                          </span>
                        </Link>
                      </li>
                      </template>
                    </ul>
                  </div>
                </transition>
              </li>
            </ul>
            <div v-if="groupIndex < menuGroups.length - 1" class="h-px bg-gray-100 my-2 mx-2"></div>
          </div>
        </div>
      </nav>
      <div class="mt-auto pb-4">
        <SidebarWidget v-if="isExpanded || isHovered || isMobileOpen" />
      </div>
    </div>
  </aside>
</template>

<script setup>
import { ref, computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import {
  GridIcon,
  CalenderIcon,
  UserCircleIcon,
  ChatIcon,
  MailIcon,
  BlogIcon,
  PieChartIcon,
  ChevronDownIcon,
  HorizontalDots,
  PageIcon,
  TableIcon,
  ListIcon,
  PlugInIcon,
  SettingsIcon,
  LocationIcon,
  CreditCardIcon,
  BellIcon,
  WalletIcon,
} from "@/icons";
import SidebarWidget from "./SidebarWidget.vue";
import BoxCubeIcon from "@/icons/BoxCubeIcon.vue";
import { useSidebar } from "@/composables/admin/useSidebar";
import { useRoute } from "@/composables/useRoute";
import { asset } from "@/lib/utils";

const page = usePage();

const { isExpanded, isMobileOpen, isHovered, openSubmenu } = useSidebar();
const { route } = useRoute();
const openNestedSubmenu = ref(null);

// Removed getAdminPath - using route() directly in template

const isActive = (routeName, fallbackPath) => {
  const currentPath = (page.url || '').split('?')[0].split('#')[0];
  const routePath = fallbackPath || route(routeName);
  return routePath !== '#' && routePath && (currentPath === routePath || currentPath.startsWith(routePath + '/'));
};

const getSubItemHref = (subItem) => subItem.path || route(subItem.route);

const getNestedSubmenuKey = (groupIndex, itemIndex, subItemName) =>
  `nested-${groupIndex}-${itemIndex}-${subItemName}`;

const toggleNestedSubmenu = (key) => {
  openNestedSubmenu.value = openNestedSubmenu.value === key ? null : key;
};

const isNestedSubmenuOpen = (groupIndex, itemIndex, subItem) => {
  const key = getNestedSubmenuKey(groupIndex, itemIndex, subItem.name);
  const isOpen = openNestedSubmenu.value === key;
  const hasActiveRoute = subItem.subItems?.some((n) => isActive(n.route, n.path));
  return isOpen || hasActiveRoute;
};

const menuGroups = [
  {
    title: "",
    items: [
      {
        icon: GridIcon,
        name: "Dashboard",
        route: "admin.dashboard",
      },
      {
        icon: UserCircleIcon,
        name: "Users",
        subItems: [
          { name: "Users", route: "admin.users.index", pro: false },
          { name: "Roles", route: "admin.users.roles", pro: false },
        ],
      },
      {
        icon: ChatIcon,
        name: "Customers",
        subItems: [
          { name: "Customers", route: "admin.customers.index", pro: false },
          { name: "Subscriptions", route: "admin.subscriptions.index", pro: false },
        ],
      },
      {
        icon: WalletIcon,
        name: "Wallets",
        subItems: [
          { name: "Wallet", route: "admin.wallets.index", pro: false },
          { name: "Topup Request", route: "admin.transfer-requests.index", pro: false },
          { name: "Wallet Transaction", route: "admin.wallet-transactions.index", pro: false },
        ],
      },
      {
        icon: ListIcon,
        name: "Category",
        subItems: [
          { name: "Categories", route: "admin.categories.index", pro: false },
          { name: "Custom Fields", route: "admin.custom-fields.index", pro: false },
        ],
      },
      {
        icon: BoxCubeIcon,
        name: "Ads",
        subItems: [
          { name: "Ads", route: "admin.ads.index", pro: false },
          { name: "Packages", route: "admin.packages.index", pro: false },
        ],
      },
      {
        icon: CreditCardIcon,
        name: "Orders",
        route: "admin.orders.index",
      },
      {
        icon: PageIcon,
        name: "Pages",
        route: "admin.pages.index",
      },
      {
        icon: BlogIcon,
        name: "Blog",
        route: "admin.blogs.index",
      },
      {
        icon: TableIcon,
        name: "Content",
        route: "admin.content.default",
      },
      {
        icon: BellIcon,
        name: "Notifications",
        route: "admin.notifications.index",
      },
      {
        icon: SettingsIcon,
        name: "Settings",
        subItems: [
          { name: "Settings", route: "admin.settings.index", pro: false },
          { name: "Redirect Links", route: "admin.settings.redirect-links.index", path: "/admin/settings/redirect-links", pro: false },
          { name: "Blacklists", route: "admin.settings.blacklists.index", path: "/admin/settings/blacklists", pro: false },
          { name: "Contact Submissions", route: "admin.contact-submissions.index", pro: false },
          { name: "Car Models", route: "admin.car-models.manage", path: "/admin/car-models/manage", pro: false },
          {
            name: "Locations",
            subItems: [
              { name: "Countries", route: "admin.locations.countries.index", pro: false },
              { name: "States", route: "admin.locations.states.hub", pro: false },
              { name: "Cities", route: "admin.locations.cities.hub", pro: false },
              { name: "City Areas", route: "admin.locations.city-areas.manage", path: "/admin/locations/city-areas/manage", pro: false },
            ],
          },
        ],
      },
    ],
  },
];

const toggleSubmenu = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  openSubmenu.value = openSubmenu.value === key ? null : key;
};

const isSubItemRouteActive = (subItem) => {
  if (subItem.subItems) {
    return subItem.subItems.some((nested) => isActive(nested.route, nested.path));
  }
  return isActive(subItem.route, subItem.path);
};

const isAnySubmenuRouteActive = computed(() => {
  return menuGroups.some((group) =>
    group.items.some(
      (item) =>
        item.subItems && item.subItems.some((subItem) => isSubItemRouteActive(subItem))
    )
  );
});

const isSubmenuOpen = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  const item = menuGroups[groupIndex]?.items[itemIndex];
  return (
    openSubmenu.value === key ||
    (isAnySubmenuRouteActive.value &&
      item?.subItems?.some((subItem) => isSubItemRouteActive(subItem)))
  );
};

const startTransition = (el) => {
  el.style.height = "auto";
  const height = el.scrollHeight;
  el.style.height = "0px";
  el.offsetHeight; // force reflow
  el.style.height = height + "px";
};

const endTransition = (el) => {
  el.style.height = "";
};
</script>
