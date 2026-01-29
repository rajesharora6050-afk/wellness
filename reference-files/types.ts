
export interface Article {
  id: string;
  title: string;
  content: string;
  updatedDate: string;
  readTime: string;
}

export interface Category {
  id: string;
  name: string;
  articles: Article[];
}

export interface Section {
  id: string;
  name: string;
  categories: Category[];
}

export interface LibraryData {
  sections: Section[];
}
