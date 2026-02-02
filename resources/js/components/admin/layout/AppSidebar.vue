<template>
  <aside
    :class="[
      'fixed mt-16 flex flex-col lg:mt-0 top-0 px-5 left-0 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-900 h-screen transition-all duration-300 ease-in-out z-99999 border-r border-gray-200',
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
        'pb-2 pt-4 flex shrink-0 justify-start',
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
      class="flex flex-col flex-1 overflow-y-auto duration-300 ease-linear no-scrollbar min-h-0"
    >
      <nav class="mb-6">
        <div class="flex flex-col gap-1 ">
          <div v-for="(menuGroup, groupIndex) in menuGroups" :key="groupIndex">
            <h2
              :class="[
                'mb-4 text-xs uppercase flex leading-[20px] text-gray-400',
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
            <ul class="flex flex-col gap-3">
              <li v-for="(item, index) in menuGroup.items" :key="item.name">
                <button
                  v-if="item.subItems"
                  @click="toggleSubmenu(groupIndex, index)"
                  :class="[
                    'menu-item group w-full flex items-center gap-1.5 text-black-light py-1',
                    {
                      'menu-item-active': isSubmenuOpen(groupIndex, index),
                      'menu-item-inactive': !isSubmenuOpen(groupIndex, index),
                    },
                    !isExpanded && !isHovered
                      ? 'lg:justify-center'
                      : 'lg:justify-start',
                  ]"
                >
                  <span
                    :class="[
                      isSubmenuOpen(groupIndex, index)
                        ? 'menu-item-icon-active'
                        : 'menu-item-icon-inactive',
                    ]"
                  >
                    <component :is="item.icon" />
                  </span>
                  <span
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="menu-item-text"
                    >{{ item.name }}</span
                  >
                  <ChevronDownIcon
                    v-if="isExpanded || isHovered || isMobileOpen"
                    :class="[
                      'ml-auto w-5 h-4 transition-transform duration-200',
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
                    'menu-item group flex items-center gap-1.5 text-black-light py-1  ',
                    {
                      'menu-item-active': isActive(item.route),
                      'menu-item-inactive': !isActive(item.route),
                    },
                    !isExpanded && !isHovered
                      ? 'lg:justify-center'
                      : 'lg:justify-start',
                  ]"
                >
                  <span
                    :class="[
                        '',
                      isActive(item.route)
                        ? 'menu-item-icon-active'
                        : 'menu-item-icon-inactive',
                    ]"
                  >
                    <component :is="item.icon" />
                  </span>
                  <span
                    v-if="isExpanded || isHovered || isMobileOpen"
                    class="menu-item-text"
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
                    <ul class="mt-2 space-y-1 ml-9">
                      <li v-for="subItem in item.subItems" :key="subItem.name">
                        <Link
                          :href="route(subItem.route)"
                          :class="[
                            'menu-dropdown-item',
                            {
                              'menu-dropdown-item-active': isActive(
                                subItem.route
                              ),
                              'menu-dropdown-item-inactive': !isActive(
                                subItem.route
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
                    </ul>
                  </div>
                </transition>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <SidebarWidget v-if="isExpanded || isHovered || isMobileOpen" />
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
  DocsIcon,
  PieChartIcon,
  ChevronDownIcon,
  HorizontalDots,
  PageIcon,
  TableIcon,
  ListIcon,
  PlugInIcon,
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

// Removed getAdminPath - using route() directly in template

const isActive = (routeName) => {
  const currentPath = page.url;
  const routePath = route(routeName);
  return currentPath === routePath || currentPath.startsWith(routePath + '/');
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
        icon: UserCircleIcon,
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
        icon: TableIcon,
        name: "Ads",
        subItems: [
          { name: "Ads", route: "admin.ads.index", pro: false },
          { name: "Packages", route: "admin.packages.index", pro: false },
        ],
      },
      {
        icon: TableIcon,
        name: "Orders",
        route: "admin.orders.index",
      },
      {
        icon: PageIcon,
        name: "Pages",
        route: "admin.pages.index",
      },
      {
        icon: BellIcon,
        name: "Notifications",
        route: "admin.notifications.index",
      },
      {
        icon: LocationIcon,
        name: "Locations",
        subItems: [
          { name: "Countries", route: "admin.locations.countries.index", pro: false },
          { name: "States", route: "admin.locations.states.hub", pro: false },
          { name: "Cities", route: "admin.locations.cities.hub", pro: false },
          { name: "City Areas", route: "admin.locations.city-areas.manage", pro: false },
        ],
      },
      {
        icon: PlugInIcon,
        name: "Settings",
        route: "admin.settings.index",
      },
    ],
  },
];

const toggleSubmenu = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  openSubmenu.value = openSubmenu.value === key ? null : key;
};

const isAnySubmenuRouteActive = computed(() => {
  return menuGroups.some((group) =>
    group.items.some(
      (item) =>
        item.subItems && item.subItems.some((subItem) => isActive(subItem.route))
    )
  );
});

const isSubmenuOpen = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  return (
    openSubmenu.value === key ||
    (isAnySubmenuRouteActive.value &&
      menuGroups[groupIndex].items[itemIndex].subItems?.some((subItem) =>
        isActive(subItem.route)
      ))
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
