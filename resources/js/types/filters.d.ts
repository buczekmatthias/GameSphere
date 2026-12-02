export interface UserListSearchData {
    contains?: string;
    role?: string;
}

export interface GenreListSearchData {
    name?: string;
}

export interface GameListSearchData {
    title?: string;
    released_after?: string;
    released_before?: string;
    genre?: string;
}

export interface DiscussionListSearchData {
    title?: string;
}
