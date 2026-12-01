<script setup lang="ts">
import { Calendar } from "@lucide/vue";
import { AppHeader } from "@/widgets/app-header";
import { AppSidebar } from "@/widgets/app-sidebar";
import { ChatWidget } from "@/widgets/chat-widget";
import { OfficialAnnouncementsCard } from "@/widgets/official-announcements";
import { Card } from "@/shared/ui/card";
import { SidebarProvider } from "@/shared/ui/sidebar";
</script>

<template>
  <SidebarProvider
    class="flex min-h-screen flex-col bg-background text-foreground font-sans"
  >
    <!-- Header / Navbar Superior -->
    <AppHeader />

    <div class="flex flex-1">
      <!-- Sidebar Lateral (Off-canvas no mobile, Collapsible no desktop) -->
      <AppSidebar />

      <!-- Conteúdo Principal Dinâmico -->
      <main class="flex-1 min-w-0 p-4 sm:p-6">
        <div class="max-w-5xl mx-auto">
          <RouterView />
        </div>
      </main>

      <!-- Coluna Lateral Direita: Destaques e Atividades -->
      <aside
        class="sticky top-16 h-[calc(100vh-4rem)] w-80 shrink-0 space-y-6 p-6 overflow-y-auto hidden lg:block"
      >
        <!-- Bloco: Comunicados Importantes / Fixados -->
        <OfficialAnnouncementsCard />

        <!-- Bloco: Aniversariantes ou Eventos do Mês -->
        <Card class="p-4 border-border bg-card space-y-3">
          <div
            class="flex items-center gap-2 text-foreground font-semibold text-sm"
          >
            <Calendar class="h-4 w-4 text-primary" />
            <span>Eventos da Semana</span>
          </div>
          <ul class="space-y-2 text-xs text-muted-foreground">
            <li class="flex justify-between items-center">
              <span>Reunião Geral All-Hands</span>
              <span class="font-medium text-foreground">Sexta, 15h</span>
            </li>
          </ul>
        </Card>
      </aside>
    </div>

    <!-- Chat -->
    <ChatWidget />
  </SidebarProvider>
</template>
