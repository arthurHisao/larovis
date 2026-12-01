<script setup lang="ts">
import { ref } from "vue";
import {
  Home,
  Megaphone,
  ChevronRight,
  Building2,
  Users,
  Briefcase,
  HelpCircle,
} from "lucide-vue-next";

import {
  Collapsible,
  CollapsibleTrigger,
  CollapsibleContent,
} from "@/shared/ui/collapsible";
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarMenuSub,
  SidebarMenuSubButton,
  SidebarMenuSubItem,
  SidebarRail,
  SidebarTrigger,
  useSidebar,
} from "@/shared/ui/sidebar";
import logo from "@/shared/assets/images/larovis.svg";

const isOpen = ref(true);
const { isMobile, setOpenMobile } = useSidebar();

const handleNavigate = () => {
  if (isMobile.value) {
    setOpenMobile(false);
  }
};
</script>

<template>
  <Sidebar
    collapsible="icon"
    class="top-16 h-[calc(100svh-4rem)]"
  >
    <SidebarHeader
      v-if="isMobile"
      class="flex-row items-center justify-between border-b border-sidebar-border px-4 h-16"
    >
      <RouterLink
        to="/"
        class="flex items-center gap-2 font-semibold text-lg tracking-tight hover:opacity-90 transition-opacity"
        @click="handleNavigate"
      >
        <div
          class="flex items-center justify-center text-primary-foreground font-bold"
        >
          <img
            :src="logo"
            class="w-14 h-auto p-1"
            alt="Logotipo"
          />
          <span class="text-primary">Larovis</span>
        </div>
      </RouterLink>

      <SidebarTrigger
        class="text-sidebar-foreground/70 hover:text-sidebar-foreground"
      />
    </SidebarHeader>

    <SidebarContent>
      <!-- Links Principais -->
      <SidebarGroup>
        <div
          class="flex items-center justify-between group-data-[collapsible=icon]:justify-center"
        >
          <SidebarGroupLabel class="group-data-[collapsible=icon]:hidden">
            Navegação
          </SidebarGroupLabel>
          <SidebarTrigger
            class="hidden md:inline-flex text-sidebar-foreground/70 hover:text-sidebar-foreground"
          />
        </div>
        <SidebarGroupContent>
          <SidebarMenu>
            <SidebarMenuItem>
              <SidebarMenuButton
                as-child
                tooltip="Feed Principal"
              >
                <RouterLink
                  :to="{ name: 'coming-soon' }"
                  @click="handleNavigate"
                >
                  <Home />
                  <span>Feed Principal</span>
                </RouterLink>
              </SidebarMenuButton>
            </SidebarMenuItem>

            <SidebarMenuItem>
              <SidebarMenuButton
                as-child
                tooltip="Comunicados"
              >
                <RouterLink
                  :to="{ name: 'coming-soon' }"
                  @click="handleNavigate"
                >
                  <Megaphone />
                  <span>Comunicados</span>
                </RouterLink>
              </SidebarMenuButton>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarGroupContent>
      </SidebarGroup>

      <!-- Sanfona: Departamentos (Collapsible) -->
      <SidebarGroup>
        <SidebarGroupLabel>Organização</SidebarGroupLabel>
        <SidebarMenu>
          <Collapsible
            v-model:open="isOpen"
            as-child
            class="group/collapsible"
          >
            <SidebarMenuItem>
              <CollapsibleTrigger as-child>
                <SidebarMenuButton tooltip="Departamentos">
                  <Building2 />
                  <span>Departamentos</span>
                  <ChevronRight
                    class="ml-auto transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90"
                  />
                </SidebarMenuButton>
              </CollapsibleTrigger>

              <CollapsibleContent>
                <SidebarMenuSub>
                  <SidebarMenuSubItem>
                    <SidebarMenuSubButton as-child>
                      <RouterLink
                        :to="{ name: 'coming-soon' }"
                        @click="handleNavigate"
                      >
                        <Building2 class="text-muted-foreground" />
                        <span>Tecnologia (TI)</span>
                      </RouterLink>
                    </SidebarMenuSubButton>
                  </SidebarMenuSubItem>

                  <SidebarMenuSubItem>
                    <SidebarMenuSubButton as-child>
                      <RouterLink
                        :to="{ name: 'coming-soon' }"
                        @click="handleNavigate"
                      >
                        <Users class="text-muted-foreground" />
                        <span>Recursos Humanos</span>
                      </RouterLink>
                    </SidebarMenuSubButton>
                  </SidebarMenuSubItem>

                  <SidebarMenuSubItem>
                    <SidebarMenuSubButton as-child>
                      <RouterLink
                        :to="{ name: 'coming-soon' }"
                        @click="handleNavigate"
                      >
                        <Briefcase class="text-muted-foreground" />
                        <span>Comercial & Vendas</span>
                      </RouterLink>
                    </SidebarMenuSubButton>
                  </SidebarMenuSubItem>
                </SidebarMenuSub>
              </CollapsibleContent>
            </SidebarMenuItem>
          </Collapsible>
        </SidebarMenu>
      </SidebarGroup>
    </SidebarContent>

    <!-- Links Úteis -->
    <SidebarFooter>
      <SidebarGroup class="p-0">
        <SidebarGroupLabel>Suporte</SidebarGroupLabel>
        <SidebarGroupContent>
          <SidebarMenu>
            <SidebarMenuItem>
              <SidebarMenuButton
                as-child
                tooltip="Central de Ajuda"
              >
                <RouterLink
                  :to="{
                    name: 'coming-soon',
                    query: { title: 'Central de Ajuda' },
                  }"
                  @click="handleNavigate"
                >
                  <HelpCircle />
                  <span>Central de Ajuda</span>
                </RouterLink>
              </SidebarMenuButton>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarGroupContent>
      </SidebarGroup>
    </SidebarFooter>

    <SidebarRail />
  </Sidebar>
</template>
