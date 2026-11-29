<script setup lang="ts">
import { computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { ArrowLeft, Construction } from "lucide-vue-next";
import { Button } from "@/shared/ui/button";
import { Card } from "@/shared/ui/card";

const props = withDefaults(
  defineProps<{
    title?: string;
    description?: string;
    backRouteName?: string;
  }>(),
  {
    title: "Em breve",
    description:
      "Esta seção está no roadmap do projeto e ainda não foi implementada nesta versão.",
    backRouteName: undefined,
  },
);

const route = useRoute();
const router = useRouter();

const displayTitle = computed(() => {
  if (props.title !== "Em breve") return props.title;
  const queryTitle = route.query.title;
  return typeof queryTitle === "string" && queryTitle.trim()
    ? queryTitle.trim()
    : "Em breve";
});

const handleBack = () => {
  if (props.backRouteName) {
    router.push({ name: props.backRouteName });
    return;
  }

  if (window.history.length > 1) {
    router.back();
  } else {
    router.push("/");
  }
};
</script>

<template>
  <div class="flex items-center justify-center py-12">
    <Card
      class="w-full max-w-md p-6 border-border bg-card text-center space-y-4"
    >
      <div
        class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-primary/10 text-primary"
      >
        <Construction class="h-5 w-5" />
      </div>

      <div class="space-y-1.5">
        <span
          class="inline-block rounded-full bg-muted px-2.5 py-0.5 text-[11px] font-medium text-muted-foreground"
        >
          Em breve
        </span>
        <h2 class="text-base font-semibold text-foreground">
          {{ displayTitle }}
        </h2>
        <p class="text-xs text-muted-foreground leading-relaxed">
          {{ description }}
        </p>
      </div>

      <div class="pt-1 flex justify-center">
        <Button
          type="button"
          variant="secondary"
          size="sm"
          class="cursor-pointer gap-1.5"
          @click="handleBack"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          Voltar
        </Button>
      </div>
    </Card>
  </div>
</template>
