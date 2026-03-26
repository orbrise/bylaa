export interface ChatUser {
    id: number;
    name: string;
    profile_image_url?: string | null;
    /** True when last activity was within the server-defined online window (e.g. 5 minutes). */
    is_online?: boolean;
}

export interface ChatMessageMedia {
    id: number;
    path: string;
    url: string;
    is_sneak: boolean;
    viewed_at?: string | null;
}

export interface ChatMessage {
    id: number;
    conversation_id: number;
    sender_id: number;
    body: string | null;
    type: 'text' | 'image' | 'sneak_image';
    read_at?: string | null;
    created_at: string;
    sender: ChatUser | null;
    media: ChatMessageMedia[];
}

export interface ChatAdRef {
    id: number;
    title: string;
    slug: string;
}

export interface ChatConversation {
    id: number;
    ad_id: number | null;
    ad: ChatAdRef | null;
    other_user: ChatUser;
    is_starred: boolean;
    is_archived: boolean;
    is_deleted?: boolean;
    messages: ChatMessage[];
}
