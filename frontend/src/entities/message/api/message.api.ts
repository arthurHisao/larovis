import { api } from "@/shared/api/axios";
import type {
  ChatMessage,
  ChatUser,
  CreatedGroupChat,
  CreateGroupPayload,
  CursorPaginatedResponse,
  UpdateGroupPayload,
} from "../model/types";

export interface GetConversationsParams {
  search?: string;
  cursor?: string | null;
}

function extractNextCursor(responseData: any): string | null {
  if (responseData?.meta?.next_cursor) {
    return responseData.meta.next_cursor;
  }
  if (responseData?.links?.next) {
    try {
      const url = new URL(responseData.links.next, "http://localhost");
      return url.searchParams.get("cursor");
    } catch {
      const match = String(responseData.links.next).match(/[?&]cursor=([^&]+)/);
      return match ? decodeURIComponent(match[1]) : null;
    }
  }
  return null;
}

export interface GetConversationMessagesParams {
  cursor?: string | null;
  per_page?: number;
}

export const messageApi = {
  async createGroup(payload: CreateGroupPayload): Promise<CreatedGroupChat> {
    const response = await api.post("/chats/groups", {
      name: payload.name,
      member_ids: payload.memberIds,
    });

    const raw = (response.data as any)?.data ?? response.data;
    return {
      ...raw,
      key: raw.key ?? `group-${raw.id}`,
      chatId: raw.chatId ?? raw.chat_id ?? raw.id,
      isGroup: true,
      department:
        raw.department ??
        (raw.members_count ? `${raw.members_count} membros` : "Grupo"),
    };
  },

  async ensureConversationRoom(userId: number): Promise<number> {
    const response = await api.post<{ chat_id: number }>(
      `/messages/${userId}/room`,
    );
    return response.data.chat_id;
  },

  async getConversations(
    params?: GetConversationsParams,
  ): Promise<CursorPaginatedResponse<ChatUser>> {
    const response = await api.get("/messages", {
      params: {
        ...(params?.search ? { search: params.search } : {}),
        ...(params?.cursor ? { cursor: params.cursor } : {}),
      },
    });

    const raw = response.data;
    const items: ChatUser[] = Array.isArray(raw)
      ? raw
      : Array.isArray(raw?.data)
        ? raw.data
        : [];

    const nextCursor = extractNextCursor(raw);

    return {
      data: items,
      links: raw?.links,
      meta: {
        ...raw?.meta,
        next_cursor: nextCursor,
      },
    };
  },

  async getConversation(
    userId: number,
    params?: GetConversationMessagesParams,
  ): Promise<CursorPaginatedResponse<ChatMessage>> {
    const response = await api.get(`/messages/${userId}`, {
      params: {
        ...(params?.cursor ? { cursor: params.cursor } : {}),
        ...(params?.per_page ? { per_page: params.per_page } : {}),
      },
    });

    const raw = response.data;
    const items: ChatMessage[] = Array.isArray(raw)
      ? raw
      : Array.isArray(raw?.data)
        ? raw.data
        : [];

    const nextCursor = extractNextCursor(raw);

    return {
      data: items,
      links: raw?.links,
      meta: {
        ...raw?.meta,
        next_cursor: nextCursor,
      },
    };
  },

  async getGroupMessages(
    chatId: number,
    params?: GetConversationMessagesParams,
  ): Promise<CursorPaginatedResponse<ChatMessage>> {
    const response = await api.get(`/chats/${chatId}/messages`, {
      params: {
        ...(params?.cursor ? { cursor: params.cursor } : {}),
        ...(params?.per_page ? { per_page: params.per_page } : {}),
      },
    });

    const raw = response.data;
    const items: ChatMessage[] = Array.isArray(raw)
      ? raw
      : Array.isArray(raw?.data)
        ? raw.data
        : [];

    const nextCursor = extractNextCursor(raw);

    return {
      data: items,
      links: raw?.links,
      meta: {
        ...raw?.meta,
        next_cursor: nextCursor,
      },
    };
  },

  async sendMessage(
    receiverId: number,
    text: string,
    parentId?: number,
  ): Promise<ChatMessage> {
    const response = await api.post<ChatMessage>("/messages", {
      receiver_id: receiverId,
      text,
      parent_id: parentId,
    });
    return (response.data as any)?.data ?? response.data;
  },

  async sendGroupMessage(
    chatId: number,
    text: string,
    parentId?: number,
  ): Promise<ChatMessage> {
    const { data } = await api.post(`/chats/${chatId}/messages`, {
      text,
      ...(parentId ? { parent_id: parentId } : {}),
    });

    return data.data ?? data;
  },

  async getGroupMembers(chatId: number): Promise<ChatUser[]> {
    const response = await api.get(`/chats/${chatId}/members`);
    return response.data?.data ?? response.data ?? [];
  },

  async markAsRead(chatId: number): Promise<void> {
    await api.post(`/chats/${chatId}/read`);
  },

  async updateGroup(payload: UpdateGroupPayload): Promise<ChatUser> {
    const formData = new FormData();
    formData.append("name", payload.name);

    payload.memberIds.forEach((id) => {
      formData.append("member_ids[]", String(id));
    });

    if (payload.coverImageFile) {
      formData.append("cover_image", payload.coverImageFile);
    }

    if (payload.removeCoverImage) {
      formData.append("remove_cover_image", "1");
    }

    const response = await api.post(`/chats/${payload.id}/groups`, formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });

    return response.data?.data ?? response.data;
  },

  async deleteGroup(chatId: number): Promise<void> {
    await api.delete(`/chats/${chatId}/groups`);
  },
};
