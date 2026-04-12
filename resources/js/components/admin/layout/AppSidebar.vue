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
          <div v-for="(menuGroup, groupIndex) in filteredMenuGroups" :key="groupIndex">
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
                      'menu-item-active': isParentRowActive(groupIndex, index),
                      'menu-item-inactive': !isParentRowActive(groupIndex, index),
                    },
                    !isExpanded && !isHovered
                      ? 'lg:justify-center lg:px-0'
                      : 'lg:justify-start',
                  ]"
                >
                  <span
                    :class="[
                      'flex items-center justify-center w-5 h-5 shrink-0',
                      isParentRowActive(groupIndex, index)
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
                      'ml-auto w-4 h-4 transition-transform duration-200 shrink-0 text-gray-500 dark:text-gray-400',
                      {
                        'rotate-180 text-brand-500 dark:text-brand-400': isSubmenuOpen(
                          groupIndex,
                          index
                        ),
                      },
                    ]"
                  />
                </button>
                <Link
                  v-else-if="item.route"
                  :href="getItemHref(item)"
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
                                  'menu-dropdown-item-active': isActiveFlatSubItem(
                                    nested,
                                    subItem.subItems
                                  ),
                                  'menu-dropdown-item-inactive': !isActiveFlatSubItem(
                                    nested,
                                    subItem.subItems
                                  ),
                                },
                                !isExpanded && !isHovered
                                  ? 'lg:justify-center'
                                  : 'lg:justify-start',
                              ]"
                            >
                              {{ nested.name }}
                              <span class="flex items-center gap-1 ml-auto">
                                <span v-if="nested.new" class="menu-dropdown-badge" :class="isActiveFlatSubItem(nested, subItem.subItems) ? 'menu-dropdown-badge-active' : 'menu-dropdown-badge-inactive'">new</span>
                                <span v-if="nested.pro" class="menu-dropdown-badge" :class="isActiveFlatSubItem(nested, subItem.subItems) ? 'menu-dropdown-badge-active' : 'menu-dropdown-badge-inactive'">pro</span>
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
                                'menu-dropdown-item-active': isActiveFlatSubItem(
                                  subItem,
                                  item.subItems
                                ),
                                'menu-dropdown-item-inactive': !isActiveFlatSubItem(
                                  subItem,
                                  item.subItems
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
                                  'menu-dropdown-badge-active': isActiveFlatSubItem(
                                    subItem,
                                    item.subItems
                                  ),
                                  'menu-dropdown-badge-inactive': !isActiveFlatSubItem(
                                    subItem,
                                    item.subItems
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
                                  'menu-dropdown-badge-active': isActiveFlatSubItem(
                                    subItem,
                                    item.subItems
                                  ),
                                  'menu-dropdown-badge-inactive': !isActiveFlatSubItem(
                                    subItem,
                                    item.subItems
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
            <div v-if="groupIndex < filteredMenuGroups.length - 1" class="h-px bg-gray-100 my-2 mx-2"></div>
          </div>
        </div>
      </nav>
      <div class="mt-auto pb-4">
        <SidebarWidget v-if="isExpanded || isHovered || isMobileOpen" />
      </div>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { useAdminPermission } from "@/composables/useAdminPermission";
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
const adminPermissions = computed(() => page.props.auth?.admin?.permissions ?? []);
const canShowAllModules = computed(() => !!page.props.auth?.admin?.show_all_modules);
const hasPermission = (permission) => adminPermissions.value.includes(permission);

const { isExpanded, isMobileOpen, isHovered, openSubmenu } = useSidebar();
const { route, hasRoute } = useRoute();
const { can } = useAdminPermission();
const openNestedSubmenu = ref(null);

// Removed getAdminPath - using route() directly in template

const isActive = (routeName, fallbackPath) => {
  const currentPath = (page.url || '').split('?')[0].split('#')[0];
  const routePath = fallbackPath || route(routeName);
  return routePath !== '#' && routePath && (currentPath === routePath || currentPath.startsWith(routePath + '/'));
};

/** Among sibling sub-links, only the longest matching path is active (avoids /admin/users matching /admin/users/roles). */
const isActiveFlatSubItem = (subItem, siblingSubItems) => {
  const currentPath = (page.url || '').split('?')[0].split('#')[0];
  const flat = siblingSubItems.filter((s) => !s.subItems);
  const candidates = flat.filter((s) => {
    const p = s.path || (s.route && hasRoute(s.route) ? route(s.route) : null);
    return p && p !== '#' && (currentPath === p || currentPath.startsWith(p + '/'));
  });
  if (candidates.length === 0) return false;
  const best = candidates.reduce((a, b) => {
    const pa = a.path || (a.route && hasRoute(a.route) ? route(a.route) : '');
    const pb = b.path || (b.route && hasRoute(b.route) ? route(b.route) : '');
    return pb.length > pa.length ? b : a;
  });
  return best === subItem;
};

const getSubItemHref = (subItem) => subItem.path || (subItem.route && hasRoute(subItem.route) ? route(subItem.route) : "#");
const getItemHref = (item) => item.path || (item.route && hasRoute(item.route) ? route(item.route) : "#");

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

const menuGroupsRaw = [
  {
    title: "",
    items: [
      {
        icon: GridIcon,
        name: "Dashboard",
        route: "admin.dashboard",
        permission: "View Dashboard",
      },
      {
        icon: UserCircleIcon,
        name: "Users",
        permissions: ["View Admin Users"],
        subItems: [
          { name: "Users", route: "admin.users.index", pro: false, permission: "View Admin Users" },
          { name: "Roles", route: "admin.users.roles", pro: false, permission: "View Roles" },
        ],
      },
      {
        icon: ChatIcon,
        name: "Customers",
        permissions: ["View Customers", "View Subscriptions"],
        subItems: [
          { name: "Customers", route: "admin.customers.index", pro: false, permission: "View Customers" },
          { name: "Subscriptions", route: "admin.subscriptions.index", pro: false, permission: "View Subscriptions" },
        ],
      },
      {
        icon: WalletIcon,
        name: "Wallets",
        permissions: ["View Wallets"],
        subItems: [
          { name: "Wallet", route: "admin.wallets.index", pro: false, permission: "View Wallets" },
          { name: "Topup Request", route: "admin.transfer-requests.index", pro: false, permission: "View Transfer Requests" },
          { name: "Wallet Transaction", route: "admin.wallet-transactions.index", pro: false, permission: "View Wallet Transactions" },
        ],
      },
      {
        icon: ListIcon,
        name: "Category",
        permissions: ["View Categories", "View Custom Fields"],
        subItems: [
          { name: "Categories", route: "admin.categories.index", pro: false, permission: "View Categories" },
          { name: "Custom Fields", route: "admin.custom-fields.index", pro: false, permission: "View Custom Fields" },
        ],
      },
      {
        icon: BoxCubeIcon,
        name: "Ads",
        permissions: ["View Ads", "View Packages"],
        subItems: [
          { name: "Ads", route: "admin.ads.index", pro: false, permission: "View Ads" },
          { name: "Packages", route: "admin.packages.index", pro: false, permission: "View Packages" },
        ],
      },
      {
        icon: CreditCardIcon,
        name: "Orders",
        route: "admin.orders.index",
        permission: "View Orders",
      },
      {
        icon: PageIcon,
        name: "Pages",
        route: "admin.pages.index",
        permission: "View Pages",
      },
      {
        icon: BlogIcon,
        name: "Blog",
        subItems: [
          { name: "Posts", route: "admin.blogs.index", path: "/admin/blogs", pro: false, permission: "View Blogs" },
          { name: "Blog menu", route: "admin.blog-menu.index", path: "/admin/blog-menu", pro: false, permission: "View Blog Menu" },
        ],
      },
      {
        icon: TableIcon,
        name: "Content",
        route: "admin.content.default",
        permission: "View Content",
      },
      {
        icon: BellIcon,
        name: "Notifications",
        route: "admin.notifications.index",
        permission: "View Notifications",
      },
      {
        icon: SettingsIcon,
        name: "Settings",
        permissions: ["View Settings"],
        subItems: [
          { name: "Settings", route: "admin.settings.index", pro: false, permission: "View Settings" },
          { name: "Redirect Links", route: "admin.settings.redirect-links.index", path: "/admin/settings/redirect-links", pro: false, permission: "View Redirect Links" },
          { name: "Blacklists", route: "admin.settings.blacklists.index", path: "/admin/settings/blacklists", pro: false, permission: "View Blacklists" },
          { name: "Contact Submissions", route: "admin.contact-submissions.index", pro: false, permission: "View Contact Submissions" },
          { name: "Car Models", route: "admin.car-models.manage", path: "/admin/car-models/manage", pro: false, permission: "View Car Models" },
          {
            name: "Locations",
            permissions: ["View Locations"],
            subItems: [
              { name: "Countries", route: "admin.locations.countries.index", pro: false, permission: "View Locations" },
              { name: "States", route: "admin.locations.states.hub", pro: false, permission: "View Locations" },
              { name: "Cities", route: "admin.locations.cities.hub", pro: false, permission: "View Locations" },
              { name: "City Areas", route: "admin.locations.city-areas.manage", path: "/admin/locations/city-areas/manage", pro: false, permission: "View Locations" },
            ],
          },
        ],
      },
    ],
  },
];

const filterNestedSubItem = (subItem) => {
  if (subItem.subItems) {
    const nested = subItem.subItems.map(filterNestedSubItem).filter(Boolean);
    if (nested.length === 0) return null;
    return { ...subItem, subItems: nested };
  }
  if (subItem.permission && !can(subItem.permission)) return null;
  return subItem;
};

const filterSubItem = (subItem) => {
  if (subItem.subItems) {
    return filterNestedSubItem(subItem);
  }
  if (subItem.permission && !can(subItem.permission)) return null;
  return subItem;
};

const filterMenuItem = (item) => {
  if (item.subItems) {
    const subs = item.subItems.map(filterSubItem).filter(Boolean);
    if (subs.length === 0) return null;
    return { ...item, subItems: subs };
  }
  if (item.permission && !can(item.permission)) return null;
  return item;
};

const menuGroups = computed(() =>
  menuGroupsRaw
    .map((group) => ({
      ...group,
      items: group.items.map(filterMenuItem).filter(Boolean),
    }))
    .filter((group) => group.items.length > 0),
);

const toggleSubmenu = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  openSubmenu.value = openSubmenu.value === key ? null : key;
};

const canShowMenuItem = (item) => {
  if (item.route && !item.path && !hasRoute(item.route)) {
    return false;
  }

  if (canShowAllModules.value) {
    return !item.subItems || item.subItems.length > 0;
  }

  if (item.permissions?.length && !item.permissions.some(hasPermission)) {
    return false;
  }

  if (!item.subItems) {
    return true;
  }

  const visibleSubItems = item.subItems.filter((subItem) => canShowMenuItem(subItem));
  return visibleSubItems.length > 0;
};

const filteredMenuGroups = computed(() =>
  menuGroups.value
    .map((group) => ({
      ...group,
      items: group.items
        .map((item) => {
          if (!item.subItems) {
            return item;
          }
          return {
            ...item,
            subItems: item.subItems.filter((subItem) => canShowMenuItem(subItem)),
          };
        })
        .filter((item) => canShowMenuItem(item)),
    }))
    .filter((group) => group.items.length > 0)
);

const isSubItemRouteActive = (subItem) => {
  if (subItem.subItems) {
    return subItem.subItems.some((nested) => isActive(nested.route, nested.path));
  }
  return isActive(subItem.route, subItem.path);
};

/** True only when this parent row’s subtree matches the current URL (not merely expanded). */
const isParentRowActive = (groupIndex, itemIndex) => {
  const item = menuGroups.value[groupIndex]?.items[itemIndex];
  if (!item?.subItems) return false;
  return item.subItems.some((subItem) => isSubItemRouteActive(subItem));
};

const isAnySubmenuRouteActive = computed(() => {
  return menuGroups.value.some((group) =>
    group.items.some(
      (item) =>
        item.subItems && item.subItems.some((subItem) => isSubItemRouteActive(subItem))
    )
  );
});

const isSubmenuOpen = (groupIndex, itemIndex) => {
  const key = `${groupIndex}-${itemIndex}`;
  const item = filteredMenuGroups.value[groupIndex]?.items[itemIndex];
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
